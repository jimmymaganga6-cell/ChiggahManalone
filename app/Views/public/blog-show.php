<section class="page-hero"><div class="container"><h1><?= e($post['title']) ?></h1><p><?= format_date($post['created_at']) ?></p></div></section>
<section class="section"><div class="narrow card"><p class="muted"><?= e($post['excerpt']) ?></p><p><?= nl2br(e($post['body'])) ?></p></div></section>
