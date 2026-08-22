<?php foreach ($rows as $r): ?>
    <div class="card" style="margin-bottom:10px;">
        <strong><?= e($r['title']) ?></strong>
        <p><?= e($r['message']) ?></p>
        <span class="muted"><?= format_date($r['created_at'], 'd M Y H:i') ?></span>
    </div>
<?php endforeach; ?>
