<table class="data"><thead><tr><th>Code</th><th>Name</th><th>Type</th><th>Progress</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td>
    <td><?= e($r['name']) ?></td>
    <td><?= e($r['type']) ?></td>
    <td><?= (int)$r['progress'] ?>%</td>
    <td><a href="<?= e(url('account/projects/'.$r['id'])) ?>">View</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
