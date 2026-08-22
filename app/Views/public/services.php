<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url()) ?>">Home</a> / Services</p>
    <h1>Services</h1>
    <p>Repair, development, networks and CCTV — one company.</p>
</div></section>
<section class="section">
    <div class="container grid-3">
        <?php foreach ($services as $s): ?>
            <a class="card service-card reveal" href="<?= e(url('services/'.$s['slug'])) ?>">
                <div class="icon-lg"><?= e($s['icon']) ?></div>
                <h3><?= e($s['name']) ?></h3>
                <p class="muted"><?= e($s['short_description']) ?></p>
                <span class="learn">Learn more →</span>
            </a>
        <?php endforeach; ?>
    </div>
    <p style="margin-top:36px;text-align:center;">
        <a class="btn btn-copper" href="<?= e(url('website-request')) ?>">Request a website</a>
        <a class="btn btn-outline" href="<?= e(url('app-request')) ?>">Request a mobile app</a>
        <a class="btn btn-ink" href="<?= e(url('quote')) ?>">Other quote</a>
    </p>
</section>
