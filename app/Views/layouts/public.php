<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Chiggah Manalone') ?> — <?= e(app_config('legal_name', 'Chiggah Manalone Technology Solutions')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>?v=3">
</head>
<body>
<?php
$svg = fn($d) => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.$d.'</svg>';
$cats = nav_categories();
$wa = preg_replace('/\D+/', '', (string) app_config('phone'));
?>
<div class="announce">
    <div class="container">Free delivery over TZS 100,000 · Genuine hardware · Repair tickets you can track · Quotes and invoices in TZS</div>
</div>
<div class="top-infobar">
    <div class="container">
        <div class="meta">
            <a href="tel:<?= e(app_config('phone')) ?>"><?= $svg('<path d="M6.5 3.5h3l1.2 3.2-2 1.2a12 12 0 0 0 6.4 6.4l1.2-2 3.2 1.2v3A16 16 0 0 1 6.5 3.5z"/>') ?> Call <?= e(app_config('phone')) ?></a>
            <a href="mailto:<?= e(app_config('email')) ?>"><?= $svg('<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>') ?> <?= e(app_config('email')) ?></a>
            <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">WhatsApp</a>
            <a href="<?= e(url('track-repair')) ?>">Track a repair</a>
        </div>
        <div class="socials">
            <span>Mon–Sat 08:00–18:00</span>
            <span><?= e(app_config('address', 'Dar es Salaam, Tanzania')) ?></span>
        </div>
    </div>
</div>

<header class="site-header">
    <div class="masthead">
        <div class="container masthead-inner">
            <a class="brand" href="<?= e(url()) ?>">
                <span class="brand-mark">
                    <svg viewBox="0 0 32 32" width="28" height="28" fill="none">
                        <circle cx="16" cy="16" r="6" stroke="#fff" stroke-width="2"/>
                        <path d="M16 3v4M16 25v4M3 16h4M25 16h4M6.2 6.2l2.8 2.8M23 23l2.8 2.8M6.2 25.8 9 23M23 9l2.8-2.8" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
                        <text x="16" y="19.2" text-anchor="middle" fill="#fff" font-size="9" font-family="Inter,sans-serif" font-weight="800">C</text>
                    </svg>
                </span>
                <span>
                    <strong>CHIGGAH MANALONE</strong>
                    <small>Hardware &amp; Software Solutions</small>
                </span>
            </a>
            <form class="search-bar" action="<?= e(url('shop')) ?>" method="get">
                <select name="cat">
                    <option value="">All Categories</option>
                    <?php foreach ($cats as $c): ?>
                        <option value="<?= e($c['slug']) ?>"><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input name="q" placeholder="Search for products, brands and more..." value="<?= e(input('q', '')) ?>">
                <button type="submit" aria-label="Search"><?= $svg('<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>') ?></button>
            </form>
            <div class="header-utils">
                <a class="util util-icon" href="<?= e(url('wishlist')) ?>" title="Wishlist">
                    <?= $svg('<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10z"/>') ?>
                    <span class="count"><?= wishlist_count() ?></span>
                </a>
                <a class="util" href="<?= e(url(Auth::check() ? (Auth::isStaff() ? 'admin' : 'account') : 'login')) ?>">
                    <?= $svg('<circle cx="12" cy="8" r="3.2"/><path d="M5 20a7 7 0 0 1 14 0"/>') ?>
                    <span><small><?= Auth::check() ? 'Account' : 'Welcome' ?></small><?= Auth::check() ? e(explode(' ', Auth::user()['name'])[0]) : 'Sign in' ?></span>
                </a>
                <a class="util util-cart" href="<?= e(url('cart')) ?>">
                    <?= $svg('<path d="M4 5h2l1.2 9h10.6L20 8H8"/><circle cx="10" cy="19" r="1.4"/><circle cx="17" cy="19" r="1.4"/>') ?>
                    <span class="count" id="cartCountBadge"><?= cart_count() ?></span>
                    <span><small>Cart</small><span id="cartHeaderTotal"><?= money(cart_total()) ?></span></span>
                </a>
            </div>
        </div>
    </div>
    <div class="main-nav">
        <div class="container">
            <button class="cat-btn" type="button" data-cats><?= $svg('<path d="M4 7h16M4 12h16M4 17h16"/>') ?> Categories</button>
            <button class="menu-btn" type="button" data-menu>Menu</button>
            <nav class="nav">
                <a class="<?= is_active('/') ? 'is-on' : '' ?>" href="<?= e(url()) ?>">Home</a>
                <div class="drop">
                    <span>Shop ▾</span>
                    <div class="drop-menu">
                        <a href="<?= e(url('shop')) ?>">All products</a>
                        <?php foreach (array_slice($cats, 0, 8) as $c): ?>
                            <a href="<?= e(url('products/'.$c['slug'])) ?>"><?= e($c['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="drop">
                    <span>Services ▾</span>
                    <div class="drop-menu">
                        <a href="<?= e(url('services')) ?>">All services</a>
                        <a href="<?= e(url('services/computer-phone-repair')) ?>">Computer &amp; phone repair</a>
                        <a href="<?= e(url('services/networking-internet-setup')) ?>">Networking &amp; internet</a>
                        <a href="<?= e(url('services/cctv-installation')) ?>">CCTV installation</a>
                        <a href="<?= e(url('services/software-development')) ?>">Software development</a>
                        <a href="<?= e(url('website-request')) ?>">Website request</a>
                        <a href="<?= e(url('book-service')) ?>">Book a service</a>
                    </div>
                </div>
                <a href="<?= e(url('track-repair')) ?>">Track repair</a>
                <a class="<?= is_active('/about') ? 'is-on' : '' ?>" href="<?= e(url('about')) ?>">About</a>
                <a class="<?= is_active('/contact') ? 'is-on' : '' ?>" href="<?= e(url('contact')) ?>">Contact</a>
                <a class="nav-quote" href="<?= e(url('quote')) ?>">Get a quote</a>
            </nav>
        </div>
        <div class="cat-menu" id="catMenu">
            <div class="container">
                <?php foreach ($cats as $c): ?>
                    <a href="<?= e(url('products/'.$c['slug'])) ?>"><?= e($c['icon'].' '.$c['name']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</header>

<?php if ($m = flash('success')): ?><div class="container"><div class="flash flash-success"><?= e($m) ?></div></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="container"><div class="flash flash-error"><?= e($m) ?></div></div><?php endif; ?>

<?= $content ?>

<section class="features-bar">
    <div class="container">
        <div class="feat"><span class="ic"><?= $svg('<rect x="3" y="7" width="13" height="10" rx="1"/><path d="M16 10h4l1 4v3h-5"/>') ?></span><div><strong>Free Delivery</strong><span>For all orders over TZS 100,000</span></div></div>
        <div class="feat"><span class="ic"><?= $svg('<path d="M4 10h9l3 7H8l-4-7z"/><path d="M16 10V6h4"/>') ?></span><div><strong>7 Days Return</strong><span>Return money within 7 days</span></div></div>
        <div class="feat"><span class="ic"><?= $svg('<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>') ?></span><div><strong>Support 24/7</strong><span>Contact us 24 hours a day</span></div></div>
        <div class="feat"><span class="ic"><?= $svg('<rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V8a4 4 0 0 1 8 0v2"/>') ?></span><div><strong>100% Secure Payment</strong><span>Your payment is safe with us</span></div></div>
        <div class="feat"><span class="ic"><?= $svg('<path d="M12 3 5 6v6c0 5 3.2 8.2 7 9 3.8-.8 7-4 7-9V6l-7-3z"/>') ?></span><div><strong>Trusted Warranty</strong><span>Up to 2 years warranty</span></div></div>
    </div>
</section>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <div class="footer-brand">
                <span class="brand-mark">C</span>
                <strong>CHIGGAH MANALONE</strong>
            </div>
            <p><?= e(app_config('tagline')) ?><br><?= e(app_config('slogan')) ?></p>
            <p><?= e(app_config('address')) ?><br>
            <a href="tel:<?= e(app_config('phone')) ?>"><?= e(app_config('phone')) ?></a><br>
            <a href="mailto:<?= e(app_config('email')) ?>"><?= e(app_config('email')) ?></a></p>
        </div>
        <div>
            <h4>Shop</h4>
            <p><a href="<?= e(url('products/laptops')) ?>">Laptops</a><br>
            <a href="<?= e(url('products/phones')) ?>">Phones</a><br>
            <a href="<?= e(url('products/networking')) ?>">Networking</a><br>
            <a href="<?= e(url('products/cctv')) ?>">CCTV</a></p>
        </div>
        <div>
            <h4>Services</h4>
            <p><a href="<?= e(url('services/computer-phone-repair')) ?>">Repair</a><br>
            <a href="<?= e(url('services/software-development')) ?>">Software</a><br>
            <a href="<?= e(url('services/networking-internet-setup')) ?>">Networking</a><br>
            <a href="<?= e(url('services/cctv-installation')) ?>">CCTV</a></p>
        </div>
        <div>
            <h4>Customers</h4>
            <p><a href="<?= e(url('track-repair')) ?>">Track a repair</a><br>
            <a href="<?= e(url('book-service')) ?>">Book a service</a><br>
            <a href="<?= e(url('quote')) ?>">Request a quote</a><br>
            <a href="<?= e(url('projects')) ?>">Portfolio</a><br>
            <a href="<?= e(url('login')) ?>">Customer login</a></p>
        </div>
    </div>
    <div class="container copy">
        <span>© <?= date('Y') ?> Chiggah Manalone Technology Solutions. All rights reserved.</span>
        <span>Dar es Salaam · Prices in TZS · VAT <?= e((string) app_config('tax_rate', 18)) ?>%</span>
    </div>
</footer>
<a class="wa-fab" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" title="Chat on WhatsApp" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor"><path d="M12.04 2C6.58 2 2.15 6.4 2.15 11.84c0 1.95.52 3.85 1.5 5.52L2 22l4.8-1.56a10 10 0 0 0 5.24 1.44h.01c5.46 0 9.89-4.4 9.89-9.84C21.94 6.4 17.5 2 12.04 2zm5.76 14.1c-.24.68-1.4 1.26-1.94 1.34-.5.07-1.12.1-1.81-.11-.42-.13-.95-.31-1.64-.6-2.89-1.25-4.77-4.16-4.92-4.35-.14-.2-1.18-1.57-1.18-3 0-1.42.74-2.12 1-2.4.24-.28.54-.35.72-.35h.52c.16 0 .39-.06.6.46.22.54.74 1.86.8 2 .07.14.11.3.02.49-.08.2-.13.31-.26.48-.13.16-.27.36-.39.49-.13.14-.26.29-.11.56.14.28.64 1.06 1.38 1.72.95.85 1.75 1.12 2.03 1.25.28.13.44.11.6-.07.17-.18.7-.81.88-1.09.18-.28.37-.23.62-.14.26.1 1.63.77 1.91.91.28.14.46.2.53.32.07.11.07.64-.17 1.32z"/></svg>
</a>
<div class="toast-stack" id="toastStack"></div>
<script src="<?= e(asset('js/app.js')) ?>?v=3"></script>
</body>
</html>
