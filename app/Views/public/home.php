<?php
$ic = fn($d) => '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.$d.'</svg>';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <div class="eyebrow">Hardware · Software · Networks · CCTV</div>
            <h1>Technology that<br><em>powers your business.</em></h1>
            <p class="lead">Shop hardware, book a repair, or request software, networking and CCTV — one company in Dar es Salaam.</p>
            <div class="hero-actions">
                <a class="btn btn-blue" href="<?= e(url('shop')) ?>"><?= $ic('<path d="M4 5h2l1.2 9h10.6L20 8H8"/><circle cx="10" cy="19" r="1.4"/><circle cx="17" cy="19" r="1.4"/>') ?> Shop products</a>
                <a class="btn btn-ghost" href="<?= e(url('quote')) ?>">Get a quote</a>
                <a class="btn btn-ghost" href="<?= e(url('track-repair')) ?>">Track a repair</a>
            </div>
            <div class="trust-row">
                <span><i><?= $ic('<path d="M12 3 5 6v6c0 5 3.2 8.2 7 9 3.8-.8 7-4 7-9V6l-7-3z"/><path d="m9 12 2 2 4-4"/>') ?></i> Genuine products</span>
                <span><i><?= $ic('<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>') ?></i> Same-day counter</span>
                <span><i><?= $ic('<rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V8a4 4 0 0 1 8 0v2"/>') ?></i> Secure payment</span>
            </div>
        </div>
        <div class="hero-showcase">
            <a class="hero-slide" href="<?= e(url('shop')) ?>">
                <span class="hero-slide-tag">In store &amp; online</span>
                <div class="hero-slide-copy">
                    <h3>Laptops, phones, networking &amp; CCTV</h3>
                    <p>Genuine hardware, stocked in Dar es Salaam and invoiced in TZS.</p>
                    <span class="btn btn-white btn-sm">Shop the catalog</span>
                </div>
            </a>
            <a class="hero-tile t-repair" href="<?= e(url('track-repair')) ?>">
                <strong>Track a repair</strong>
                <span>Workshop tickets from diagnosis to collection</span>
            </a>
            <a class="hero-tile t-quote" href="<?= e(url('quote')) ?>">
                <strong>Request a quote</strong>
                <span>Software, websites, CCTV and networks</span>
            </a>
        </div>
    </div>
</section>

<nav class="quick-cats">
    <div class="container">
        <?php
        $quick = [
            ['laptops', 'Laptops', '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>'],
            ['desktop-pcs', 'Desktops', '<rect x="5" y="3" width="14" height="11" rx="1"/><path d="M9 20h6M12 14v6"/>'],
            ['printers', 'Printers', '<rect x="5" y="9" width="14" height="8" rx="1"/><path d="M7 9V5h10v4M8 13h3"/>'],
            ['accessories', 'Accessories', '<circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/><path d="M10.2 10.2 13.8 13.8"/>'],
            ['networking', 'Networking', '<circle cx="12" cy="5" r="2"/><circle cx="5" cy="18" r="2"/><circle cx="19" cy="18" r="2"/><path d="M12 7v4M12 11 5 16M12 11l7 5"/>'],
            ['cctv', 'CCTV Systems', '<circle cx="12" cy="12" r="3"/><path d="M4 12s3-6 8-6 8 6 8 6-3 6-8 6-8-6-8-6z"/>'],
            [null, 'Repairs', '<path d="M14 4h6v6M10 20H4v-6M20 4 10 14M4 20l6-6"/>', url('services/computer-phone-repair')],
            [null, 'Software Dev', '<rect x="4" y="5" width="16" height="14" rx="2"/><path d="m8 10 3 3-3 3M13 16h4"/>', url('services/software-development')],
            [null, 'Web Development', '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 4 3 14 0 18M12 3c-3 4-3 14 0 18"/>', url('services/web-development')],
            [null, 'Mobile Apps', '<rect x="8" y="3" width="8" height="18" rx="2"/><path d="M11 18h2"/>', url('app-request')],
        ];
        foreach ($quick as $q):
            $href = $q[3] ?? url('products/'.$q[0]);
        ?>
            <a class="quick-cat" href="<?= e($href) ?>">
                <span class="ic"><?= $ic($q[2]) ?></span>
                <?= e($q[1]) ?>
            </a>
        <?php endforeach; ?>
    </div>
</nav>

<section class="section promo-section">
    <div class="container promo-row">
        <a class="promo-banner p-shop" href="<?= e(url('shop')) ?>">
            <span class="kicker" style="color:#93c5fd">Shop</span>
            <h3>Laptops, phones &amp; accessories</h3>
            <p>In-stock hardware with TZS invoices and warranty.</p>
        </a>
        <a class="promo-banner p-repair" href="<?= e(url('services/computer-phone-repair')) ?>">
            <span class="kicker" style="color:#99f6e4">Workshop</span>
            <h3>Computer &amp; phone repair</h3>
            <p>Every job gets a ticket you can track.</p>
        </a>
        <a class="promo-banner p-field" href="<?= e(url('services/cctv-installation')) ?>">
            <span class="kicker" style="color:#fde68a">Field</span>
            <h3>CCTV &amp; networking</h3>
            <p>Survey, install, test and handover.</p>
        </a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head center reveal">
            <div>
                <div class="kicker">What we do</div>
                <h2>Our Core Services</h2>
                <p class="muted">One team for the counter, workshop, studio and field.</p>
            </div>
        </div>
        <div class="grid-3">
            <?php
            $core = [
                ['Computer & Phone Repair', 'Diagnosis, screens, boards and data recovery with an online ticket you can track.', 'computer-phone-repair', '<path d="M14.7 6.3a4 4 0 0 1 2.6 6.7L10 20H6v-4l7.3-7.4a4 4 0 0 1 1.4-1.3z"/>'],
                ['Networking & Internet', 'LAN, Wi-Fi, routers, switches and internet setup for offices and shops.', 'networking-internet-setup', '<circle cx="12" cy="5" r="2"/><circle cx="5" cy="18" r="2"/><circle cx="19" cy="18" r="2"/><path d="M12 7v4M12 11 5 16M12 11l7 5"/>'],
                ['CCTV Installation', 'Site survey, cameras, DVR/NVR, testing and handover with warranty.', 'cctv-installation', '<circle cx="12" cy="12" r="3"/><path d="M3 12s3.5-7 9-7 9 7 9 7-3.5 7-9 7-9-7-9-7z"/>'],
                ['Software Development', 'Web, mobile and desktop systems from quotation through maintenance.', 'software-development', '<rect x="4" y="5" width="16" height="14" rx="2"/><path d="m8 10 3 3-3 3"/>'],
                ['Hardware Solutions', 'Custom PCs, POS kits and hardware specified for how you actually work.', 'hardware-development', '<rect x="4" y="7" width="16" height="10" rx="1"/><path d="M8 7V5h8v2M9 12h.01M12 12h.01M15 12h.01"/>'],
                ['Web Development', 'Corporate sites, portals and e-commerce with hosting and admin training.', 'web-development', '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 4 3 14 0 18M12 3c-3 4-3 14 0 18"/>'],
            ];
            foreach ($core as $c): ?>
                <a class="card service-card reveal" href="<?= e(url('services/'.$c[2])) ?>">
                    <div class="ic"><?= $ic($c[3]) ?></div>
                    <h3><?= e($c[0]) ?></h3>
                    <p class="muted"><?= e($c[1]) ?></p>
                    <span class="learn">Learn More →</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section soft">
    <div class="container">
        <div class="section-head center reveal">
            <div>
                <div class="kicker">How it works</div>
                <h2>From inquiry to handover</h2>
            </div>
        </div>
        <div class="steps">
            <div class="step reveal"><div class="num">1</div><h3>Tell us the need</h3><p class="muted">Shop online, request a quote, or walk in with a device.</p></div>
            <div class="step reveal"><div class="num">2</div><h3>We specify &amp; quote</h3><p class="muted">Clear TZS pricing, parts, timeline and warranty in writing.</p></div>
            <div class="step reveal"><div class="num">3</div><h3>We deliver the work</h3><p class="muted">Sales, repair, install or software — tracked in your account.</p></div>
            <div class="step reveal"><div class="num">4</div><h3>Support after</h3><p class="muted">Invoices, tickets and follow-up from the same team.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container product-tabs">
        <div class="section-head">
            <div>
                <div class="kicker">Shop</div>
                <h2>Featured Products</h2>
            </div>
            <div class="tabs">
                <button type="button" class="is-on" data-tab="featured">Featured</button>
                <button type="button" data-tab="bestsellers">Best Sellers</button>
                <button type="button" data-tab="new">New Arrivals</button>
                <button type="button" data-tab="sale">On Sale</button>
            </div>
        </div>
        <div class="grid-6 is-on" data-pane="featured">
            <?php foreach (array_slice($featured, 0, 8) as $product) { View::partial('product-card', compact('product')); } ?>
        </div>
        <div class="grid-6" data-pane="bestsellers">
            <?php foreach (array_slice($bestsellers, 0, 8) as $product) { View::partial('product-card', compact('product')); } ?>
        </div>
        <div class="grid-6" data-pane="new">
            <?php foreach (array_slice($newArrivals, 0, 8) as $product) { View::partial('product-card', compact('product')); } ?>
        </div>
        <div class="grid-6" data-pane="sale">
            <?php foreach (array_slice($onSale ?: $featured, 0, 8) as $product) { View::partial('product-card', compact('product')); } ?>
        </div>
        <p style="text-align:center;margin-top:28px;"><a class="btn btn-outline" href="<?= e(url('shop')) ?>">Browse all products</a></p>
    </div>
</section>

<?php if (!empty($portfolio)): ?>
<section class="section soft">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="kicker">Work</div>
                <h2>Recent projects</h2>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= e(url('projects')) ?>">View portfolio</a>
        </div>
        <div class="grid-4">
            <?php foreach ($portfolio as $item): ?>
                <a class="card work-card reveal" href="<?= e(url('projects/'.$item['slug'])) ?>">
                    <div class="media"><?= e(strtoupper($item['category'] ?? 'PROJECT')) ?></div>
                    <h3><?= e($item['title']) ?></h3>
                    <p class="muted"><?= e(str_limit($item['summary'] ?? '', 90)) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-band">
    <div class="container">
        <div>
            <div class="eyebrow" style="color:#7dd3fc;">Need a system, not just a product?</div>
            <h2>Tell us the job. We’ll quote in TZS.</h2>
            <p class="muted" style="color:#c7d7f5;max-width:46ch;">Software, websites, networks, CCTV and repairs — one conversation, one invoice.</p>
        </div>
        <div class="cta-actions">
            <a class="btn btn-white" href="<?= e(url('quote')) ?>">Request a quote</a>
            <a class="btn btn-ghost" href="<?= e(url('contact')) ?>">Talk to the team</a>
        </div>
    </div>
</section>

<?php if (!empty($posts)): ?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="kicker">Insights</div>
                <h2>From the workshop</h2>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= e(url('blog')) ?>">All articles</a>
        </div>
        <div class="grid-3">
            <?php foreach ($posts as $post): ?>
                <a class="card news-card reveal" href="<?= e(url('blog/'.($post['slug'] ?? $post['id']))) ?>">
                    <time><?= e(format_date($post['created_at'] ?? $post['published_at'] ?? '', 'd M Y')) ?></time>
                    <h3><?= e($post['title']) ?></h3>
                    <p class="muted"><?= e(str_limit($post['excerpt'] ?? $post['body'] ?? '', 110)) ?></p>
                    <span class="learn">Read article →</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
