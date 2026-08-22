<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url()) ?>">Home</a> / Blog</p>
    <h1>Blog / News</h1>
    <p>Notes from the workshop, studio and field team.</p>
</div></section>
<section class="section">
    <div class="container grid-3">
        <?php foreach ($posts as $post): ?>
            <a class="card news-card" href="<?= e(url('blog/'.$post['slug'])) ?>">
                <time><?= e(format_date($post['created_at'] ?? '', 'd M Y')) ?></time>
                <h3><?= e($post['title']) ?></h3>
                <p class="muted"><?= e($post['excerpt']) ?></p>
                <span class="learn">Read article →</span>
            </a>
        <?php endforeach; ?>
        <?php if (!$posts): ?>
            <div class="card empty-state"><p class="muted">No articles yet.</p></div>
        <?php endif; ?>
    </div>
</section>
