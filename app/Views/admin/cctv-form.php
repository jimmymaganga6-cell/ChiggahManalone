<form class="card form" method="post" style="max-width:760px;">
    <?= csrf_field() ?>
    <label>Customer</label>
    <select name="customer_id"><option value="">—</option><?php foreach ($customers as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
    <label>Client name</label><input name="client_name" required>
    <label>Location</label><input name="location">
    <div class="grid-2">
        <div><label>Number of cameras</label><input type="number" name="number_of_cameras"></div>
        <div><label>Camera type</label><input name="camera_type"></div>
        <div><label>DVR/NVR</label><input name="dvr_nvr"></div>
        <div><label>Storage</label><input name="storage"></div>
        <div><label>Cabling</label><input name="cabling"></div>
        <div><label>Installation cost</label><input type="number" name="installation_cost"></div>
        <div><label>Technician</label>
            <select name="technician_id"><?php foreach ($techs as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select>
        </div>
        <div><label>Installation date</label><input type="date" name="installation_date"></div>
        <div><label>Warranty</label><input name="warranty" value="12 months"></div>
    </div>
    <label>Notes</label><textarea name="notes"></textarea>
    <button class="btn btn-copper" style="margin-top:12px;">Create</button>
</form>
