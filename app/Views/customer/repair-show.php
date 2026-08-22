<div class="card">
    <h3><?= e($repair['ticket_number']) ?></h3>
    <p><?= e($repair['device_type']) ?> · <?= e($repair['brand']) ?> <?= e($repair['model']) ?></p>
    <p>Status <span class="badge <?= status_class($repair['status']) ?>"><?= e(status_label($repair['status'])) ?></span></p>
    <ul class="timeline">
        <?php foreach ($logs as $log): ?>
            <li><strong><?= e(status_label($log['status'])) ?></strong> · <?= format_date($log['created_at'], 'd M Y H:i') ?><br><?= e($log['note']) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
