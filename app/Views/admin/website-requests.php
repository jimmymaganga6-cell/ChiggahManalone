<table class="data"><thead><tr><th>Code</th><th>Client</th><th>Type</th><th>Budget</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td>
    <td><?= e($r['client_name']) ?></td>
    <td><?= e($r['website_type']) ?></td>
    <td><?= money($r['budget']) ?></td>
    <td><?= e($r['status']) ?></td>
    <td>
        <?php if ($r['status'] !== 'converted'): ?>
        <form method="post" action="<?= e(url('admin/website-requests/'.$r['id'].'/convert')) ?>">
            <?= csrf_field() ?><button class="btn btn-sm btn-copper">Convert to project</button>
        </form>
        <?php else: ?>
            <a href="<?= e(url('admin/projects/'.$r['project_id'])) ?>">Project</a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table>
