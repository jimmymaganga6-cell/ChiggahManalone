<form class="card form" method="post" style="margin-bottom:18px;max-width:720px;">
    <?= csrf_field() ?>
    <label>Title</label><input name="title" required>
    <label>Category</label>
    <select name="category"><option>Web</option><option>Mobile</option><option>Desktop</option><option>Networking</option><option>CCTV</option></select>
    <label>Client</label><input name="client">
    <label>Year</label><input name="year" value="<?= date('Y') ?>">
    <label>Summary</label><textarea name="summary"></textarea>
    <label>Description</label><textarea name="description"></textarea>
    <button class="btn btn-ink" style="margin-top:8px;">Add item</button>
</form>
<?php foreach ($rows as $r): ?>
    <p><?= e($r['title']) ?> — <?= e($r['client']) ?></p>
<?php endforeach; ?>
