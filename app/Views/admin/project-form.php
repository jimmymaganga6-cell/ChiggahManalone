<form class="card form" method="post" style="max-width:720px;">
    <?= csrf_field() ?>
    <label>Type</label>
    <select name="type"><option>software</option><option>web</option><option>mobile</option><option>desktop</option></select>
    <label>Client</label>
    <select name="client_id"><option value="">—</option><?php foreach ($customers as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
    <label>Project name</label><input name="name" required>
    <label>Platform / stack</label><input name="platform" placeholder="PHP, Flutter, POS, School system…">
    <label>Requirements</label><textarea name="requirements"></textarea>
    <label>Budget</label><input type="number" name="budget">
    <label>Start</label><input type="date" name="start_date">
    <label>Deadline</label><input type="date" name="deadline">
    <label>Developer</label>
    <select name="developer_id"><?php foreach ($devs as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select>
    <button class="btn btn-copper" style="margin-top:12px;">Create project</button>
</form>
