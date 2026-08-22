<table class="data"><thead><tr><th>Code</th><th>Total</th><th>Status</th><th>Payment</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td>
    <td><?= money($r['total']) ?></td>
    <td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
    <td><?= e($r['payment_status']) ?></td>
    <td><a href="<?= e(url('account/orders/'.$r['id'])) ?>">View</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php if (!$rows): ?><p class="muted">No orders yet. <a href="<?= e(url('shop')) ?>">Shop now</a></p><?php endif; ?>
