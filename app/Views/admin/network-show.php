<div class="card">
    <h3><?= e($job['code']) ?></h3>
    <p><?= e($job['client_name']) ?> · <?= e($job['location']) ?></p>
    <p><?= e($job['service_type']) ?> · <?= e($job['network_type']) ?> · <?= (int)$job['number_of_devices'] ?> devices</p>
    <p>Router <?= e($job['router']) ?> · Switches <?= e($job['switches']) ?> · AP <?= e($job['access_points']) ?> · <?= e($job['cables']) ?></p>
    <form method="post" class="form" style="max-width:480px;">
        <?= csrf_field() ?>
        <label>Status</label>
        <select name="status"><?php foreach ($statuses as $s): ?>
            <option value="<?= $s ?>" <?= $job['status']===$s?'selected':'' ?>><?= e(status_label($s)) ?></option>
        <?php endforeach; ?></select>
        <label>Cost</label><input type="number" name="installation_cost" value="<?= e($job['installation_cost']) ?>">
        <label>Maintenance</label><textarea name="maintenance"><?= e($job['maintenance']) ?></textarea>
        <label>Notes</label><textarea name="notes"><?= e($job['notes']) ?></textarea>
        <button class="btn btn-ink" style="margin-top:10px;">Update</button>
    </form>
</div>
