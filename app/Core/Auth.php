<?php
declare(strict_types=1);

class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $user = Database::fetch('SELECT * FROM users WHERE email = ? AND status = ? LIMIT 1', [$email, 'active']);
        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_role'] = $user['role'];
        Database::update('users', ['last_login' => now()], 'id = ?', [$user['id']]);
        audit('login', 'users', $user['id']);
        return true;
    }

    public static function logout(): void
    {
        audit('logout', 'users', self::id());
        unset($_SESSION['user_id'], $_SESSION['user_role']);
        session_regenerate_id(true);
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function user(): ?array
    {
        static $cached = false;
        static $user = null;
        if ($cached) {
            return $user;
        }
        $cached = true;
        if (!self::id()) {
            return null;
        }
        $user = Database::fetch('SELECT * FROM users WHERE id = ?', [self::id()]);
        return $user;
    }

    public static function role(): string
    {
        return $_SESSION['user_role'] ?? (self::user()['role'] ?? 'guest');
    }

    public static function hasRole(string $role): bool
    {
        return self::role() === $role;
    }

    public static function hasAnyRole(array $roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    public static function isStaff(): bool
    {
        return self::check() && self::role() !== 'customer';
    }

    public static function isAdmin(): bool
    {
        return self::hasAnyRole(['super_admin', 'admin', 'manager']);
    }

    public static function can(string $ability): bool
    {
        $role = self::role();
        if ($role === 'super_admin') {
            return true;
        }
        $map = self::permissions();
        $allowed = $map[$role] ?? [];
        return in_array('*', $allowed, true) || in_array($ability, $allowed, true);
    }

    public static function permissions(): array
    {
        return [
            'admin' => ['*'],
            'manager' => [
                'dashboard', 'sales', 'products', 'inventory', 'orders', 'customers',
                'repairs', 'projects', 'networking', 'cctv', 'quotes', 'invoices',
                'payments', 'reports', 'employees.view', 'support', 'services',
            ],
            'cashier' => ['dashboard', 'orders', 'payments', 'invoices', 'pos', 'customers'],
            'sales' => ['dashboard', 'orders', 'products.view', 'customers', 'quotes', 'invoices'],
            'software_developer' => ['dashboard', 'projects'],
            'web_developer' => ['dashboard', 'projects'],
            'mobile_developer' => ['dashboard', 'projects'],
            'network_technician' => ['dashboard', 'networking', 'services'],
            'cctv_technician' => ['dashboard', 'cctv', 'services'],
            'repair_technician' => ['dashboard', 'repairs'],
            'inventory_staff' => ['dashboard', 'products', 'inventory', 'suppliers'],
            'delivery_staff' => ['dashboard', 'orders.view'],
            'customer' => ['portal'],
        ];
    }

    public static function register(array $data): int
    {
        $id = Database::insert('users', [
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'] ?? '',
            'password'   => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'       => $data['role'] ?? 'customer',
            'status'     => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        if (($data['role'] ?? 'customer') === 'customer') {
            Database::insert('customers', [
                'user_id'    => $id,
                'company'    => $data['company'] ?? '',
                'address'    => $data['address'] ?? '',
                'city'       => $data['city'] ?? '',
                'created_at' => now(),
            ]);
        }
        return $id;
    }

    public static function customerId(): ?int
    {
        $u = self::user();
        if (!$u) {
            return null;
        }
        $c = Database::fetch('SELECT id FROM customers WHERE user_id = ?', [$u['id']]);
        return $c ? (int) $c['id'] : null;
    }

    /** Create a customers row if the logged-in user does not have one yet. */
    public static function ensureCustomer(): ?int
    {
        $uid = self::id();
        if (!$uid) {
            return null;
        }
        $existing = self::customerId();
        if ($existing) {
            return $existing;
        }
        return Database::insert('customers', [
            'user_id'    => $uid,
            'company'    => '',
            'address'    => '',
            'city'       => '',
            'created_at' => now(),
        ]);
    }

    public static function employeeId(): ?int
    {
        $u = self::user();
        if (!$u) {
            return null;
        }
        $e = Database::fetch('SELECT id FROM employees WHERE user_id = ?', [$u['id']]);
        return $e ? (int) $e['id'] : null;
    }
}
