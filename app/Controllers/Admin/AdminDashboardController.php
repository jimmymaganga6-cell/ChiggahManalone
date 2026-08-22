<?php
declare(strict_types=1);

class AdminDashboardController
{
    public function index(): void
    {
        require_login('admin');
        $today = today();
        $monthStart = date('Y-m-01');
        $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
        $lastMonthEnd = date('Y-m-t', strtotime('first day of last month'));

        $unpaid = Database::fetch("SELECT COUNT(*) AS c, COALESCE(SUM(total - amount_paid),0) AS s FROM invoices WHERE status IN ('unpaid','partial')");
        $stats = [
            'sales_today'     => Database::sum('orders', 'total', 'DATE(created_at) = ? AND status != ?', [$today, 'cancelled']),
            'sales_month'     => Database::sum('orders', 'total', 'created_at >= ? AND status != ?', [$monthStart . ' 00:00:00', 'cancelled']),
            'sales_last'      => Database::sum('orders', 'total', 'DATE(created_at) BETWEEN ? AND ? AND status != ?', [$lastMonthStart, $lastMonthEnd, 'cancelled']),
            'payments_today'  => Database::sum('payments', 'amount', 'DATE(COALESCE(paid_at, created_at)) = ? AND status = ?', [$today, 'paid']),
            'orders'          => Database::count('orders'),
            'orders_today'    => Database::count('orders', 'DATE(created_at) = ?', [$today]),
            'orders_open'     => Database::count('orders', "status IN ('pending','confirmed','processing')"),
            'active_repairs'  => Database::count('repairs', "status NOT IN ('collected','cancelled')"),
            'projects'        => Database::count('projects', "status NOT IN ('completed','cancelled')"),
            'customers'       => Database::count('customers'),
            'low_stock'       => Database::count('products', 'stock <= low_stock AND status = ?', ['active']),
            'quotes_open'     => Database::count('quotations', "status IN ('new','quoted')"),
            'tickets_open'    => Database::count('support_tickets', "status NOT IN ('resolved','closed')"),
            'unpaid_invoices' => (int) ($unpaid['c'] ?? 0),
            'unpaid_amount'   => (float) ($unpaid['s'] ?? 0),
        ];

        $recentOrders = Database::fetchAll('SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN customers c ON c.id = o.customer_id LEFT JOIN users u ON u.id = c.user_id ORDER BY o.id DESC LIMIT 8');
        $recentRepairs = Database::fetchAll('SELECT * FROM repairs ORDER BY id DESC LIMIT 8');
        $recentProjects = Database::fetchAll('SELECT * FROM projects ORDER BY id DESC LIMIT 6');
        $recentQuotes = Database::fetchAll("SELECT * FROM quotations WHERE status IN ('new','quoted') ORDER BY id DESC LIMIT 6");
        $unpaidInvoices = Database::fetchAll("SELECT * FROM invoices WHERE status IN ('unpaid','partial') ORDER BY due_date IS NULL, due_date ASC, id DESC LIMIT 6");
        $openTickets = Database::fetchAll("SELECT * FROM support_tickets WHERE status NOT IN ('resolved','closed') ORDER BY id DESC LIMIT 5");
        $low = Database::fetchAll('SELECT * FROM products WHERE stock <= low_stock ORDER BY stock ASC LIMIT 8');

        $salesSeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i days"));
            $salesSeries[] = [
                'label' => date('D j', strtotime($d)),
                'value' => Database::sum('orders', 'total', 'DATE(created_at) = ? AND status != ?', [$d, 'cancelled']),
            ];
        }

        $pipeline = array_fill_keys([
            'received', 'diagnosis', 'quote_sent', 'customer_approval',
            'waiting_for_parts', 'under_repair', 'testing', 'ready_for_collection',
        ], 0);
        foreach (Database::fetchAll('SELECT status, COUNT(*) c FROM repairs GROUP BY status') as $row) {
            $key = (string) $row['status'];
            if (isset($pipeline[$key])) {
                $pipeline[$key] = (int) $row['c'];
            }
        }

        $hour = (int) date('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        View::render('admin/dashboard', compact(
            'stats', 'recentOrders', 'recentRepairs', 'recentProjects', 'recentQuotes',
            'unpaidInvoices', 'openTickets', 'low', 'salesSeries', 'pipeline', 'greeting'
        ) + ['title' => 'Dashboard'], 'admin');
    }

    public function settings(): void
    {
        require_role(['super_admin', 'admin']);
        $rows = Database::fetchAll('SELECT * FROM settings');
        $settings = [];
        foreach ($rows as $r) {
            $settings[$r['setting_key']] = $r['setting_value'];
        }
        View::render('admin/settings', compact('settings') + ['title' => 'Settings'], 'admin');
    }

    public function settingsSave(): void
    {
        csrf_verify();
        require_role(['super_admin', 'admin']);
        foreach (['name', 'legal_name', 'tagline', 'slogan', 'phone', 'email', 'address', 'tax_rate'] as $key) {
            $val = trim((string) input($key, ''));
            $exists = Database::fetch('SELECT id FROM settings WHERE setting_key = ?', [$key]);
            if ($exists) {
                Database::update('settings', ['setting_value' => $val, 'updated_at' => now()], 'setting_key = ?', [$key]);
            } else {
                Database::insert('settings', ['setting_key' => $key, 'setting_value' => $val, 'updated_at' => now()]);
            }
        }
        flash('success', 'Settings saved.');
        redirect('admin/settings');
    }

    public function notifications(): void
    {
        require_login('admin');
        $rows = Database::fetchAll('SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 50', [Auth::id()]);
        Database::execute('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [Auth::id()]);
        View::render('admin/notifications', ['title' => 'Notifications', 'rows' => $rows], 'admin');
    }
}
