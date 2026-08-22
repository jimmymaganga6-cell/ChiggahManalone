<form class="card form" method="post" style="max-width:760px;">
    <?= csrf_field() ?>
    <label>Customer</label>
    <select name="customer_id"><option value="">—</option><?php foreach ($customers as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
    <label>Client name</label><input name="client_name" required>
    <label>Location</label><input name="location">
    <label>Service type</label>
    <select name="service_type">
        <?php foreach (['Network Installation','Router Configuration','Switch Configuration','Wi-Fi Installation','LAN Installation','Internet Setup','Server Configuration','Network Maintenance','Network Troubleshooting'] as $s): ?>
            <option><?= $s ?></option>
        <?php endforeach; ?>
    </select>
    <div class="grid-2">
        <div><label>Network type</label><input name="network_type"></div>
        <div><label>Number of devices</label><input type="number" name="number_of_devices"></div>
        <div><label>Router</label><input name="router"></div>
        <div><label>Switches</label><input name="switches"></div>
        <div><label>Access points</label><input name="access_points"></div>
        <div><label>Cables</label><input name="cables"></div>
        <div><label>Technician</label>
            <select name="technician_id"><?php foreach ($techs as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select>
        </div>
        <div><label>Installation cost</label><input type="number" name="installation_cost"></div>
    </div>
    <label>Notes</label><textarea name="notes"></textarea>
    <button class="btn btn-copper" style="margin-top:12px;">Create</button>
</form>
