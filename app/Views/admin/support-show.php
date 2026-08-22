<div class="card">
    <h3><?= e($ticket['ticket_number']) ?></h3>
    <p><?= e($ticket['customer_name']) ?> · <?= e($ticket['subject']) ?></p>
    <p><?= nl2br(e($ticket['description'])) ?></p>
    <?php foreach ($messages as $m): ?>
        <p><strong><?= e($m['name'] ?? 'User') ?></strong> · <?= format_date($m['created_at'], 'd M Y H:i') ?><br><?= nl2br(e($m['message'])) ?></p>
    <?php endforeach; ?>
    <form method="post" class="form">
        <?= csrf_field() ?>
        <label>Status</label>
        <select name="status">
            <?php foreach (['open','assigned','in_progress','resolved','closed'] as $s): ?>
                <option <?= $ticket['status']===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <label>Priority</label>
        <select name="priority">
            <?php foreach (['low','medium','high','urgent'] as $s): ?>
                <option <?= $ticket['priority']===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <label>Assign</label>
        <select name="assigned_to"><option value="">—</option><?php foreach ($staff as $s): ?>
            <option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option>
        <?php endforeach; ?></select>
        <label>Reply</label><textarea name="message"></textarea>
        <button class="btn btn-ink" style="margin-top:10px;">Update ticket</button>
    </form>
</div>
