<table class="data"><thead><tr><th>Code</th><th>Service</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['code']) ?></td><td><?= e($r['service_type']) ?></td><td><?= e(status_label($r['status'])) ?></td><td><?= format_date($r['created_at']) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
