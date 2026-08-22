<table class="data"><thead><tr><th>Ticket</th><th>Device</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['ticket_number']) ?></td>
    <td><?= e($r['brand'].' '.$r['model']) ?></td>
    <td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
    <td><a href="<?= e(url('account/repairs/'.$r['id'])) ?>">Track</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
