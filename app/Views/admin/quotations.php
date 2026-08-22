<table class="data"><thead><tr><th>Code</th><th>Name</th><th>Type</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td>
    <td><?= e($r['name']) ?></td>
    <td><?= e($r['service_type']) ?></td>
    <td><?= money($r['total']) ?></td>
    <td><?= e($r['status']) ?></td>
    <td><a href="<?= e(url('admin/quotations/'.$r['id'])) ?>">Open</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
