<form class="card form" method="post" style="margin-bottom:20px;max-width:640px;">
    <?= csrf_field() ?>
    <label>Subject</label><input name="subject" required>
    <label>Priority</label>
    <select name="priority"><option>low</option><option selected>medium</option><option>high</option><option>urgent</option></select>
    <label>Description</label><textarea name="description" required></textarea>
    <button class="btn btn-ink" style="margin-top:10px;">Open ticket</button>
</form>
<table class="data"><thead><tr><th>Ticket</th><th>Subject</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['ticket_number']) ?></td>
    <td><?= e($r['subject']) ?></td>
    <td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
    <td><a href="<?= e(url('account/support/'.$r['id'])) ?>">Open</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
