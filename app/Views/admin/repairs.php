<p><a class="btn btn-copper" href="<?= e(url('admin/repairs/create')) ?>">New ticket</a></p>
<table class="data"><thead><tr><th>Ticket</th><th>Customer</th><th>Device</th><th>Status</th><th>Tech</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['ticket_number']) ?></td>
    <td><?= e($r['customer_name']) ?></td>
    <td><?= e($r['brand'].' '.$r['model']) ?></td>
    <td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
    <td><?= e($r['tech']) ?></td>
    <td><a href="<?= e(url('admin/repairs/'.$r['id'])) ?>">Open</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
