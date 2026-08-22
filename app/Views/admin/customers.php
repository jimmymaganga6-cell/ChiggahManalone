<table class="data"><thead><tr><th>Name</th><th>Company</th><th>Phone</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['name']) ?></td>
    <td><?= e($r['company']) ?></td>
    <td><?= e($r['phone']) ?></td>
    <td><a href="<?= e(url('admin/customers/'.$r['id'])) ?>">Open</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
