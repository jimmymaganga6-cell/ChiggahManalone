<form class="card form" method="post" style="max-width:760px;">
    <?= csrf_field() ?>
    <label>Existing customer</label>
    <select name="customer_id"><option value="">Walk-in</option><?php foreach ($customers as $c): ?>
        <option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option>
    <?php endforeach; ?></select>
    <div class="grid-2">
        <div><label>Customer name</label><input name="customer_name" required></div>
        <div><label>Phone</label><input name="phone" required></div>
        <div><label>Device type</label>
            <select name="device_type"><option>computer</option><option>laptop</option><option>phone</option><option>printer</option><option>other</option></select>
        </div>
        <div><label>Brand</label><input name="brand"></div>
        <div><label>Model</label><input name="model"></div>
        <div><label>Serial / IMEI</label><input name="serial_imei"></div>
        <div><label>Accessories received</label><input name="accessories_received"></div>
        <div><label>Device condition</label><input name="device_condition"></div>
        <div><label>Technician</label>
            <select name="technician_id"><?php foreach ($techs as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select>
        </div>
        <div><label>Estimated cost</label><input type="number" name="estimated_cost"></div>
    </div>
    <label>Problem</label><textarea name="problem" required></textarea>
    <button class="btn btn-copper" style="margin-top:12px;">Open ticket</button>
</form>
