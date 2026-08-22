<p><a class="btn btn-copper" href="<?= e(url('admin/products/create')) ?>">New product</a></p>
<form method="get" class="form" style="max-width:280px;margin:12px 0;"><input name="q" value="<?= e($q) ?>" placeholder="Search name or SKU"></form>
<table class="data">
<thead><tr><th>SKU</th><th>Name</th><th>Brand</th><th>Price</th><th>Stock</th><th></th></tr></thead>
<tbody>
<?php foreach ($page['rows'] as $p): ?>
<tr>
    <td><?= e($p['sku']) ?></td>
    <td><?= e($p['name']) ?></td>
    <td><?= e($p['brand_name']) ?></td>
    <td><?= money((float)$p['selling_price']-(float)$p['discount']) ?></td>
    <td><?= (int)$p['stock'] ?></td>
    <td><a href="<?= e(url('admin/products/'.$p['id'].'/edit')) ?>">Edit</a></td>
</tr>
<?php endforeach; ?>
</tbody></table>
