<table class="data"><thead><tr><th>Code</th><th>Name</th><th>Service</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td>
    <td><?= e($r['name']) ?></td>
    <td><?= e($r['service_type']) ?></td>
    <td><?= e($r['status']) ?></td>
    <td>
        <form method="post" action="<?= e(url('admin/service-requests/'.$r['id'])) ?>">
            <?= csrf_field() ?>
            <select name="status">
                <?php foreach (['pending','assigned','in_progress','completed','cancelled'] as $s): ?>
                    <option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-ghost">Save</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table>
