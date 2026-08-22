<?php
$roles = ['admin','manager','cashier','sales','software_developer','web_developer','mobile_developer','network_technician','cctv_technician','repair_technician','inventory_staff','delivery_staff'];
?>
<div class="split">
    <table class="data"><thead><tr><th>Code</th><th>Name</th><th>Role</th><th>Dept</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['employee_code']) ?></td><td><?= e($r['name']) ?></td><td><?= e(status_label($r['role'])) ?></td><td><?= e($r['department']) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
    <form class="card form" method="post">
        <?= csrf_field() ?>
        <h3>Add employee</h3>
        <label>Name</label><input name="name" required>
        <label>Email</label><input type="email" name="email" required>
        <label>Phone</label><input name="phone">
        <label>Role</label>
        <select name="role"><?php foreach ($roles as $role): ?><option value="<?= $role ?>"><?= e(status_label($role)) ?></option><?php endforeach; ?></select>
        <label>Job title</label><input name="job_title">
        <label>Department</label><input name="department">
        <label>Salary</label><input type="number" name="salary">
        <label>Hire date</label><input type="date" name="hire_date" value="<?= today() ?>">
        <label>Temp password</label><input name="password" value="ChangeMe123">
        <button class="btn btn-ink" style="margin-top:10px;">Create</button>
    </form>
</div>
