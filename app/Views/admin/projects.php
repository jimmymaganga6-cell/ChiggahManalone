<p>
    <a class="btn btn-copper" href="<?= e(url('admin/projects/create')) ?>">New project</a>
    <a class="btn btn-ghost" href="<?= e(url('admin/projects')) ?>">All</a>
    <a class="btn btn-ghost" href="<?= e(url('admin/projects?type=web')) ?>">Web</a>
    <a class="btn btn-ghost" href="<?= e(url('admin/projects?type=mobile')) ?>">Mobile</a>
    <a class="btn btn-ghost" href="<?= e(url('admin/projects?type=desktop')) ?>">Desktop</a>
</p>
<table class="data"><thead><tr><th>Code</th><th>Name</th><th>Type</th><th>Client</th><th>Status</th><th>%</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['code']) ?></td>
    <td><?= e($r['name']) ?></td>
    <td><?= e($r['type']) ?></td>
    <td><?= e($r['client_name']) ?></td>
    <td><span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
    <td><?= (int)$r['progress'] ?>%</td>
    <td><a href="<?= e(url('admin/projects/'.$r['id'])) ?>">Open</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
