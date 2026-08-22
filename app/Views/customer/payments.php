<table class="data"><thead><tr><th>Code</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['code']) ?></td><td><?= money($r['amount']) ?></td><td><?= e($r['method']) ?></td><td><?= e($r['status']) ?></td><td><?= format_date($r['paid_at']) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
