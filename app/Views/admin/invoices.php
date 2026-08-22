<p><a class="btn btn-copper" href="<?= e(url('admin/invoices/create')) ?>">New invoice</a></p>
<table class="data"><thead><tr><th>Invoice</th><th>Customer</th><th>Total</th><th>Paid</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td>
    <td><?= e($r['customer_name']) ?></td>
    <td><?= money($r['total']) ?></td>
    <td><?= money($r['amount_paid']) ?></td>
    <td><span class="badge <?= status_class($r['status']) ?>"><?= e($r['status']) ?></span></td>
    <td><a href="<?= e(url('admin/invoices/'.$r['id'])) ?>">Print</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
