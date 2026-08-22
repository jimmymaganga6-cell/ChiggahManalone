<table class="data"><thead><tr><th>Ticket</th><th>Subject</th><th>Priority</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['ticket_number']) ?></td>
    <td><?= e($r['subject']) ?></td>
    <td><?= e($r['priority']) ?></td>
    <td><?= e($r['status']) ?></td>
    <td><a href="<?= e(url('admin/support/'.$r['id'])) ?>">Open</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
