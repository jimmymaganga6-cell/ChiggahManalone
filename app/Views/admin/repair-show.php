<div class="split">
    <div class="card">
        <h3><?= e($repair['ticket_number']) ?></h3>
        <p><?= e($repair['customer_name']) ?> · <?= e($repair['phone']) ?></p>
        <p><?= e($repair['device_type']) ?> · <?= e($repair['brand']) ?> <?= e($repair['model']) ?> · <?= e($repair['serial_imei']) ?></p>
        <p><?= e($repair['problem']) ?></p>
        <p>Accessories: <?= e($repair['accessories_received']) ?> · Condition: <?= e($repair['device_condition']) ?></p>
        <h4>Workflow</h4>
        <ul class="timeline">
            <?php foreach ($logs as $log): ?>
                <li><?= e(status_label($log['status'])) ?> · <?= format_date($log['created_at'], 'd M Y H:i') ?><br><?= e($log['note']) ?></li>
            <?php endforeach; ?>
        </ul>
        <h4>Parts</h4>
        <?php foreach ($parts as $p): ?><p><?= e($p['part_name']) ?> × <?= $p['quantity'] ?> — <?= money($p['cost']) ?></p><?php endforeach; ?>
    </div>
    <form class="card form" method="post">
        <?= csrf_field() ?>
        <label>Status</label>
        <select name="status"><?php foreach ($statuses as $s): ?>
            <option value="<?= $s ?>" <?= $repair['status']===$s?'selected':'' ?>><?= e(status_label($s)) ?></option>
        <?php endforeach; ?></select>
        <label>Technician</label>
        <select name="technician_id"><?php foreach ($techs as $t): ?>
            <option value="<?= $t['id'] ?>" <?= $repair['technician_id']==$t['id']?'selected':'' ?>><?= e($t['name']) ?></option>
        <?php endforeach; ?></select>
        <label>Estimated cost</label><input type="number" name="estimated_cost" value="<?= e($repair['estimated_cost']) ?>">
        <label>Actual cost</label><input type="number" name="actual_cost" value="<?= e($repair['actual_cost']) ?>">
        <label>Status note</label><input name="log_note">
        <label>Notes</label><textarea name="notes"><?= e($repair['notes']) ?></textarea>
        <h4>Add part</h4>
        <label>Part name</label><input name="part_name">
        <label>Qty</label><input type="number" name="part_qty" value="1">
        <label>Cost</label><input type="number" name="part_cost">
        <button class="btn btn-ink" style="margin-top:10px;">Update repair</button>
    </form>
</div>
