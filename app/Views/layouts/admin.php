<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>?v=4">
</head>
<body>
<?php
$here = current_url_path();
$on = static function (string $path) use ($here): string {
    $path = '/' . ltrim($path, '/');
    $active = $path === '/admin'
        ? ($here === '/admin')
        : ($here === $path || strpos($here, $path . '/') === 0);
    return $active ? 'is-on' : '';
};
$unread = Auth::id() ? Database::count('notifications', 'user_id = ? AND is_read = 0', [Auth::id()]) : 0;
?>
<div class="app">
    <aside class="sidebar" id="adminSidebar">
        <a class="brand" href="<?= e(url('admin')) ?>" style="margin:8px 8px 16px;display:flex;">
            <span class="brand-mark">C</span>
            <span>Admin</span>
        </a>
        <div class="group">Overview</div>
        <a class="<?= $on('/admin') ?>" href="<?= e(url('admin')) ?>">Dashboard</a>
        <a class="<?= $on('/admin/pos') ?>" href="<?= e(url('admin/pos')) ?>">POS / Sales</a>
        <a class="<?= $on('/admin/reports') ?>" href="<?= e(url('admin/reports')) ?>">Reports</a>
        <a class="<?= $on('/admin/notifications') ?>" href="<?= e(url('admin/notifications')) ?>">Notifications<?php if ($unread): ?> <span class="nav-count"><?= (int)$unread ?></span><?php endif; ?></a>
        <div class="group">Shop</div>
        <a class="<?= $on('/admin/products') ?>" href="<?= e(url('admin/products')) ?>">Products</a>
        <a class="<?= $on('/admin/inventory') ?>" href="<?= e(url('admin/inventory')) ?>">Inventory</a>
        <a class="<?= $on('/admin/orders') ?>" href="<?= e(url('admin/orders')) ?>">Orders</a>
        <a class="<?= $on('/admin/suppliers') ?>" href="<?= e(url('admin/suppliers')) ?>">Suppliers</a>
        <a class="<?= $on('/admin/purchases') ?>" href="<?= e(url('admin/purchases')) ?>">Purchases</a>
        <div class="group">Operations</div>
        <a class="<?= $on('/admin/repairs') ?>" href="<?= e(url('admin/repairs')) ?>">Repairs</a>
        <a class="<?= $on('/admin/projects') ?>" href="<?= e(url('admin/projects')) ?>">Projects</a>
        <a class="<?= $on('/admin/website-requests') ?>" href="<?= e(url('admin/website-requests')) ?>">Website Requests</a>
        <a class="<?= $on('/admin/networking') ?>" href="<?= e(url('admin/networking')) ?>">Networking</a>
        <a class="<?= $on('/admin/cctv') ?>" href="<?= e(url('admin/cctv')) ?>">CCTV</a>
        <a class="<?= $on('/admin/service-requests') ?>" href="<?= e(url('admin/service-requests')) ?>">Service Requests</a>
        <div class="group">Business</div>
        <a class="<?= $on('/admin/customers') ?>" href="<?= e(url('admin/customers')) ?>">Customers</a>
        <a class="<?= $on('/admin/employees') ?>" href="<?= e(url('admin/employees')) ?>">Employees</a>
        <a class="<?= $on('/admin/quotations') ?>" href="<?= e(url('admin/quotations')) ?>">Quotations</a>
        <a class="<?= $on('/admin/invoices') ?>" href="<?= e(url('admin/invoices')) ?>">Invoices</a>
        <a class="<?= $on('/admin/payments') ?>" href="<?= e(url('admin/payments')) ?>">Payments</a>
        <a class="<?= $on('/admin/expenses') ?>" href="<?= e(url('admin/expenses')) ?>">Expenses</a>
        <a class="<?= $on('/admin/support') ?>" href="<?= e(url('admin/support')) ?>">Support</a>
        <div class="group">Content</div>
        <a class="<?= $on('/admin/blog') ?>" href="<?= e(url('admin/blog')) ?>">Blog</a>
        <a class="<?= $on('/admin/portfolio') ?>" href="<?= e(url('admin/portfolio')) ?>">Portfolio</a>
        <a class="<?= $on('/admin/settings') ?>" href="<?= e(url('admin/settings')) ?>">Settings</a>
        <a href="<?= e(url()) ?>">← Website</a>
        <a href="<?= e(url('logout')) ?>">Logout</a>
        <div class="sidebar-user">
            <strong><?= e(Auth::user()['name'] ?? '') ?></strong>
            <span><?= e(status_label(Auth::role())) ?></span>
        </div>
    </aside>
    <main class="app-main">
        <div class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" type="button" data-sidebar aria-label="Menu">☰</button>
                <div>
                    <div class="kicker">Chiggah Manalone</div>
                    <h1><?= e($title) ?></h1>
                </div>
            </div>
            <div class="admin-tools">
                <a class="btn btn-sm btn-blue" href="<?= e(url('admin/pos')) ?>">POS</a>
                <a class="note-bell" href="<?= e(url('admin/notifications')) ?>" title="Notifications">
                    🔔<?php if ($unread): ?><span class="count"><?= (int)$unread ?></span><?php endif; ?>
                </a>
                <div class="admin-who"><?= e(Auth::user()['name'] ?? '') ?> · <?= e(status_label(Auth::role())) ?></div>
            </div>
        </div>
        <?php if ($m = flash('success')): ?><div class="flash flash-success"><?= e($m) ?></div><?php endif; ?>
        <?php if ($m = flash('error')): ?><div class="flash flash-error"><?= e($m) ?></div><?php endif; ?>
        <?= $content ?>
    </main>
</div>
<script src="<?= e(asset('js/app.js')) ?>?v=4"></script>
</body>
</html>
