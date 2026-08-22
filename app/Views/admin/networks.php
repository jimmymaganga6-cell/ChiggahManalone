<p><a class="btn btn-copper" href="<?= e(url('admin/networking/create')) ?>">New network job</a></p>
<table class="data"><thead><tr><th>Code</th><th>Client</th><th>Service</th><th>Status</th><th>Cost</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td><td><?= e($r['client_name']) ?></td><td><?= e($r['service_type']) ?></td>
    <td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
    <td><?= money($r['installation_cost']) ?></td>
    <td><a href="<?= e(url('admin/networking/'.$r['id'])) ?>">Open</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
