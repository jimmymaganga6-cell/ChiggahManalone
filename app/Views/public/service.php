<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url('services')) ?>">Services</a> / <?= e($service['name']) ?></p>
    <div class="kicker"><?= e($service['icon']) ?> Service</div>
    <h1><?= e($service['name']) ?></h1>
    <p><?= e($service['short_description']) ?></p>
</div></section>
<section class="section">
    <div class="container split">
        <div class="card">
            <p><?= nl2br(e($service['description'])) ?></p>
            <p>
                <a class="btn btn-copper" href="<?= e(url('quote')) ?>">Request a Quote</a>
                <a class="btn btn-outline" href="<?= e(url('book-service')) ?>">Book this service</a>
            </p>
        </div>
        <aside class="card">
            <h3>Also offered</h3>
            <?php foreach ($related as $r): ?>
                <p><a href="<?= e(url('services/'.$r['slug'])) ?>"><?= e($r['icon'].' '.$r['name']) ?></a></p>
            <?php endforeach; ?>
        </aside>
    </div>
</section>
