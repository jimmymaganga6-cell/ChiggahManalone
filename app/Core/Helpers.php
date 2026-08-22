<?php
declare(strict_types=1);

function app_config(?string $key = null, $default = null)
{
    static $config;
    if ($config === null) {
        $config = require CONFIG . '/app.php';
        try {
            if (class_exists('Database')) {
                $rows = Database::fetchAll('SELECT setting_key, setting_value FROM settings');
                foreach ($rows as $row) {
                    $config[$row['setting_key']] = $row['setting_value'];
                }
            }
        } catch (Throwable $e) {
            // settings table may not exist yet
        }
    }
    if ($key === null) {
        return $config;
    }
    return $config[$key] ?? $default;
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return BASE_URL . ($path === '' ? '' : '/' . $path);
}

function asset(string $path): string
{
    return url('public/' . ltrim($path, '/'));
}

function redirect(string $path, int $code = 302): void
{
    if (preg_match('#^https?://#', $path)) {
        header('Location: ' . $path, true, $code);
    } else {
        header('Location: ' . url($path), true, $code);
    }
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($amount, bool $decimals = false): string
{
    $n = (float) $amount;
    $fmt = $decimals ? number_format($n, 2) : number_format($n, 0);
    return 'TZS ' . $fmt;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['_csrf'] ?? '', (string) $token)) {
        http_response_code(419);
        die('Invalid security token. Please refresh and try again.');
    }
}

function flash(string $key, ?string $message = null)
{
    if ($message === null) {
        $val = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $val;
    }
    $_SESSION['_flash'][$key] = $message;
}

function old(string $key, $default = '')
{
    return $_SESSION['_old'][$key] ?? ($_POST[$key] ?? $default);
}

function set_old(array $data): void
{
    $_SESSION['_old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function slug(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string) $text, '-');
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function today(): string
{
    return date('Y-m-d');
}

function format_date(?string $date, string $format = 'd M Y'): string
{
    if (!$date) {
        return '—';
    }
    $ts = strtotime($date);
    return $ts ? date($format, $ts) : '—';
}

function status_label(string $status): string
{
    return ucwords(str_replace('_', ' ', $status));
}

function status_class(string $status): string
{
    $map = [
        'paid' => 'ok', 'completed' => 'ok', 'collected' => 'ok', 'resolved' => 'ok',
        'closed' => 'ok', 'active' => 'ok', 'approved' => 'ok', 'published' => 'ok',
        'ready_for_collection' => 'ok', 'handover' => 'ok', 'maintenance' => 'ok',
        'pending' => 'warn', 'open' => 'warn', 'assigned' => 'warn', 'in_progress' => 'warn',
        'partial' => 'warn', 'diagnosis' => 'warn', 'quote_sent' => 'warn',
        'waiting_for_parts' => 'warn', 'under_repair' => 'warn', 'testing' => 'warn',
        'quotation' => 'warn', 'development' => 'warn', 'inquiry' => 'warn',
        'requirement_analysis' => 'warn', 'site_survey' => 'warn', 'equipment_preparation' => 'warn',
        'installation' => 'warn', 'configuration' => 'warn', 'low' => 'warn',
        'failed' => 'danger', 'unpaid' => 'danger', 'cancelled' => 'danger', 'refunded' => 'danger',
        'delayed' => 'danger', 'out_of_stock' => 'danger', 'rejected' => 'danger',
        'received' => 'info', 'draft' => 'muted', 'inactive' => 'muted',
    ];
    return $map[$status] ?? 'info';
}

function generate_code(string $prefix, string $table, string $column = 'code'): string
{
    $row = Database::fetch("SELECT $column FROM $table WHERE $column LIKE ? ORDER BY id DESC LIMIT 1", [$prefix . '%']);
    $next = 1;
    if ($row && preg_match('/(\d+)$/', $row[$column], $m)) {
        $next = ((int) $m[1]) + 1;
    }
    return $prefix . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
}

function audit(string $action, string $entity = '', $entityId = null, array $meta = []): void
{
    try {
        Database::insert('audit_logs', [
            'user_id'    => Auth::id(),
            'action'     => $action,
            'entity'     => $entity,
            'entity_id'  => $entityId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250),
            'meta'       => json_encode($meta),
            'created_at' => now(),
        ]);
    } catch (Throwable $e) {
        // ignore
    }
}

function notify(int $userId, string $title, string $message, string $link = ''): void
{
    Database::insert('notifications', [
        'user_id'    => $userId,
        'title'      => $title,
        'message'    => $message,
        'link'       => $link,
        'is_read'    => 0,
        'created_at' => now(),
    ]);
}

function require_login(string $guard = 'any'): void
{
    if (!Auth::check()) {
        flash('error', 'Please sign in to continue.');
        $_SESSION['_intended'] = $_SERVER['REQUEST_URI'] ?? url('login');
        redirect('login');
    }
    if ($guard === 'admin' && !Auth::isStaff()) {
        http_response_code(403);
        die('Access denied.');
    }
    if ($guard === 'customer' && Auth::isStaff() && !Auth::hasRole('customer')) {
        // staff can still view customer pages if needed; customers only
        if (Auth::user()['role'] !== 'customer') {
            redirect('admin');
        }
    }
}

function require_role(array $roles): void
{
    require_login('admin');
    if (!Auth::hasAnyRole($roles) && !Auth::hasRole('super_admin')) {
        http_response_code(403);
        View::render('admin/denied', ['title' => 'Access denied'], 'admin');
        exit;
    }
}

function paginate(string $sql, array $params, int $perPage = 12): array
{
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $countSql = 'SELECT COUNT(*) AS c FROM (' . $sql . ') AS _p';
    $total = (int) Database::fetch($countSql, $params)['c'];
    $pages = max(1, (int) ceil($total / $perPage));
    $offset = ($page - 1) * $perPage;
    $rows = Database::fetchAll($sql . " LIMIT $perPage OFFSET $offset", $params);
    return compact('rows', 'total', 'page', 'pages', 'perPage');
}

function upload_file(array $file, string $folder, array $allowed = ['jpg','jpeg','png','webp','gif','pdf','doc','docx','zip']): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        return null;
    }
    $dir = PUBLIC_PATH . '/uploads/' . $folder;
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $name = uniqid('f_', true) . '.' . $ext;
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }
    return 'uploads/' . $folder . '/' . $name;
}

function cart(): array
{
    return $_SESSION['cart'] ?? [];
}

function cart_count(): int
{
    $n = 0;
    foreach (cart() as $item) {
        $n += (int) $item['qty'];
    }
    return $n;
}

function cart_total(): float
{
    $t = 0;
    foreach (cart() as $item) {
        $t += ((float) $item['price'] * (int) $item['qty']);
    }
    return $t;
}

function wishlist(): array
{
    return $_SESSION['wishlist'] ?? [];
}

function wishlist_count(): int
{
    return count(wishlist());
}

function in_wishlist($id): bool
{
    return isset($_SESSION['wishlist'][(int) $id]);
}

function product_image(array $product): string
{
    if (!empty($product['image'])) {
        return asset($product['image']);
    }
    $slug = $product['category_slug'] ?? '';
    $map = [
        'laptops' => 'img/hero-laptop.png',
        'phones' => 'img/hero-phone.png',
        'desktop-pcs' => 'img/hero-laptop.png',
        'cctv' => 'img/hero-cctv.png',
        'routers' => 'img/hero-router.png',
        'networking' => 'img/hero-router.png',
        'switches' => 'img/hero-router.png',
        'printers' => 'img/hero-laptop.png',
    ];
    return asset($map[$slug] ?? 'img/hero-laptop.png');
}

function nav_categories(): array
{
    static $rows;
    if ($rows === null) {
        try {
            $rows = Database::fetchAll('SELECT * FROM categories ORDER BY sort_order, name');
        } catch (Throwable $e) {
            $rows = [];
        }
    }
    return $rows;
}

function current_url_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (BASE_PATH && strpos($uri, BASE_PATH) === 0) {
        $uri = substr($uri, strlen(BASE_PATH));
    }
    $uri = preg_replace('#^/index\.php#', '', $uri);
    $uri = '/' . ltrim((string) $uri, '/');
    if ($uri !== '/' && substr($uri, -10) === '/index.php') {
        $uri = '/';
    }
    return rtrim($uri, '/') ?: '/';
}

function is_active(string $path): bool
{
    $current = current_url_path();
    $path = '/' . ltrim($path, '/');
    if ($path === '/') {
        return $current === '/';
    }
    return $current === $path || strpos($current, $path . '/') === 0;
}

function json_response($data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function input(string $key, $default = null)
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

function str_limit(?string $text, int $len = 120): string
{
    $text = trim((string) $text);
    $length = function_exists('mb_strlen') ? mb_strlen($text) : strlen($text);
    if ($length <= $len) {
        return $text;
    }
    $cut = function_exists('mb_substr') ? mb_substr($text, 0, $len - 1) : substr($text, 0, $len - 1);
    return $cut . '…';
}
