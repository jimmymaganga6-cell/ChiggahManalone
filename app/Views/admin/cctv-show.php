<div class="card">
    <h3><?= e($job['code']) ?></h3>
    <p><?= e($job['client_name']) ?> · <?= e($job['location']) ?></p>
    <p><?= (int)$job['number_of_cameras'] ?> × <?= e($job['camera_type']) ?> · <?= e($job['dvr_nvr']) ?> · <?= e($job['storage']) ?></p>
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
