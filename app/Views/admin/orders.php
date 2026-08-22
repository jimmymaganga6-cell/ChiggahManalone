<table class="data"><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Pay</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td>
    <td><?= e($r['customer_name']) ?></td>
    <td><?= money($r['total']) ?></td>
    <td><?= e($r['status']) ?></td>
    <td><?= e($r['payment_status']) ?></td>
    <td><a href="<?= e(url('admin/orders/'.$r['id'])) ?>">Open</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
