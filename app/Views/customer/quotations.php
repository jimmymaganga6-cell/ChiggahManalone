<table class="data"><thead><tr><th>Code</th><th>Type</th><th>Total</th><th>Status</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['code']) ?></td><td><?= e($r['service_type']) ?></td><td><?= money($r['total']) ?></td><td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td></tr>
<?php endforeach; ?>
</tbody></table>
