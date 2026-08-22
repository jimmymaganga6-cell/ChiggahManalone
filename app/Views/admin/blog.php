<form class="card form" method="post" style="margin-bottom:18px;max-width:720px;">
    <?= csrf_field() ?>
    <label>Title</label><input name="title" required>
    <label>Excerpt</label><textarea name="excerpt"></textarea>
    <label>Body</label><textarea name="body"></textarea>
    <button class="btn btn-ink" style="margin-top:8px;">Publish</button>
</form>
<?php foreach ($rows as $r): ?>
    <p><a href="<?= e(url('blog/'.$r['slug'])) ?>"><?= e($r['title']) ?></a> · <?= e($r['status']) ?></p>
<?php endforeach; ?>
