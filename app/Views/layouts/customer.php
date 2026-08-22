<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — My Account</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <a class="brand" href="<?= e(url('account')) ?>" style="margin:8px 8px 20px;display:flex;">
            <span class="brand-mark">C</span><span>My Account</span>
        </a>
        <?php
        $links = [
            'account' => 'Dashboard',
            'account/profile' => 'Profile',
            'account/orders' => 'My Orders',
            'account/repairs' => 'My Repairs',
            'account/projects' => 'My Projects',
            'account/services' => 'Service Requests',
            'account/quotations' => 'Quotations',
            'account/invoices' => 'Invoices',
            'account/payments' => 'Payments',
            'account/downloads' => 'Downloads',
            'account/support' => 'Support Tickets',
            'account/notifications' => 'Notifications',
        ];
        foreach ($links as $href => $label): ?>
            <a class="<?= is_active('/'.$href) ? 'is-on' : '' ?>" href="<?= e(url($href)) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
        <a href="<?= e(url()) ?>">← Website</a>
        <a href="<?= e(url('logout')) ?>">Logout</a>
    </aside>
    <main class="app-main">
        <div class="topbar">
            <h1><?= e($title) ?></h1>
            <div><?= e(Auth::user()['name'] ?? '') ?></div>
        </div>
        <?php if ($m = flash('success')): ?><div class="flash flash-success"><?= e($m) ?></div><?php endif; ?>
        <?php if ($m = flash('error')): ?><div class="flash flash-error"><?= e($m) ?></div><?php endif; ?>
        <?= $content ?>
    </main>
</div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
