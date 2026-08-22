<p><a class="btn btn-copper" href="<?= e(url('admin/cctv/create')) ?>">New CCTV project</a></p>
<table class="data"><thead><tr><th>Code</th><th>Client</th><th>Cameras</th><th>Status</th><th>Cost</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td><td><?= e($r['client_name']) ?></td><td><?= (int)$r['number_of_cameras'] ?></td>
    <td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
    <td><?= money($r['installation_cost']) ?></td>
    <td><a href="<?= e(url('admin/cctv/'.$r['id'])) ?>">Open</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
