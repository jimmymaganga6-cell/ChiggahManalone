<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url()) ?>">Home</a> / Projects</p>
    <h1>Projects / Portfolio</h1>
    <p>Selected systems, networks and applications.</p>
</div></section>
<section class="section">
    <div class="container grid-2">
        <?php foreach ($items as $item): ?>
            <a class="card work-card" href="<?= e(url('projects/'.$item['slug'])) ?>">
                <div class="media"><?= e(strtoupper($item['category'] ?: 'PROJECT')) ?></div>
                <div class="chip"><?= e($item['category']) ?> · <?= e($item['year']) ?></div>
                <h3><?= e($item['title']) ?></h3>
                <p class="muted"><?= e($item['client']) ?></p>
                <p><?= e($item['summary']) ?></p>
            </a>
        <?php endforeach; ?>
        <?php if (!$items): ?>
            <div class="card empty-state"><p class="muted">Projects will appear here.</p></div>
        <?php endif; ?>
    </div>
</section>
