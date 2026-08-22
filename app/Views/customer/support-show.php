<div class="card">
    <h3><?= e($ticket['ticket_number']) ?> — <?= e($ticket['subject']) ?></h3>
    <p><?= nl2br(e($ticket['description'])) ?></p>
    <?php foreach ($messages as $m): ?>
        <p><strong><?= e($m['name'] ?? 'Staff') ?></strong> · <?= format_date($m['created_at'], 'd M Y H:i') ?><br><?= nl2br(e($m['message'])) ?></p>
    <?php endforeach; ?>
    <form class="form" method="post">
        <?= csrf_field() ?>
        <label>Reply</label><textarea name="message" required></textarea>
        <button class="btn btn-ink" style="margin-top:8px;">Send</button>
    </form>
</div>
