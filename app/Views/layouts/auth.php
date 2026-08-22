<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — Chiggah Manalone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body>
<div class="auth-shell">
    <aside class="auth-art">
        <div>
            <a class="brand" href="<?= e(url()) ?>" style="color:#fff;"><span class="brand-mark">C</span><span>CHIGGAH MANALONE</span></a>
            <h1 style="margin-top:48px;font-size:2.6rem;">Your orders, repairs and projects in one place.</h1>
            <p>Sign in to checkout, track workshop tickets, view invoices and follow software work in Dar es Salaam.</p>
        </div>
        <p class="muted" style="color:#9fb4d8;">Technology Solutions That Power Your Business.</p>
    </aside>
    <section class="auth-form">
        <div class="auth-card">
            <?= $content ?>
        </div>
    </section>
</div>
</body>
</html>
