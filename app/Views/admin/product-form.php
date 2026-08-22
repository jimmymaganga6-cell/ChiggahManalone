<form class="card form" method="post" enctype="multipart/form-data" style="max-width:760px;">
    <?= csrf_field() ?>
    <div class="grid-2">
        <div><label>Name</label><input name="name" value="<?= e($product['name'] ?? '') ?>" required></div>
        <div><label>SKU</label><input name="sku" value="<?= e($product['sku'] ?? '') ?>"></div>
        <div><label>Brand</label>
            <select name="brand_id"><?php foreach ($brands as $b): ?>
                <option value="<?= $b['id'] ?>" <?= (($product['brand_id']??'')==$b['id'])?'selected':'' ?>><?= e($b['name']) ?></option>
            <?php endforeach; ?></select>
        </div>
        <div><label>Category</label>
            <select name="category_id"><?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (($product['category_id']??'')==$c['id'])?'selected':'' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?></select>
        </div>
        <div><label>Model</label><input name="model" value="<?= e($product['model'] ?? '') ?>"></div>
        <div><label>Serial number</label><input name="serial_number" value="<?= e($product['serial_number'] ?? '') ?>"></div>
        <div><label>Buying price</label><input type="number" step="0.01" name="buying_price" value="<?= e($product['buying_price'] ?? 0) ?>"></div>
        <div><label>Selling price</label><input type="number" step="0.01" name="selling_price" value="<?= e($product['selling_price'] ?? 0) ?>"></div>
        <div><label>Discount</label><input type="number" step="0.01" name="discount" value="<?= e($product['discount'] ?? 0) ?>"></div>
        <div><label>Stock</label><input type="number" name="stock" value="<?= e($product['stock'] ?? 0) ?>"></div>
        <div><label>Low stock</label><input type="number" name="low_stock" value="<?= e($product['low_stock'] ?? 5) ?>"></div>
        <div><label>Warranty</label><input name="warranty" value="<?= e($product['warranty'] ?? '') ?>"></div>
    </div>
    <label>Specifications</label><textarea name="specifications"><?= e($product['specifications'] ?? '') ?></textarea>
    <label>Description</label><textarea name="description"><?= e($product['description'] ?? '') ?></textarea>
    <label>Image</label><input type="file" name="image" accept="image/*">
    <label><input type="checkbox" name="is_featured" value="1" <?= !empty($product['is_featured'])?'checked':'' ?>> Featured</label>
    <label>Status</label>
    <select name="status">
        <option value="active">active</option>
        <option value="inactive" <?= (($product['status']??'')==='inactive')?'selected':'' ?>>inactive</option>
        <option value="out_of_stock" <?= (($product['status']??'')==='out_of_stock')?'selected':'' ?>>out of stock</option>
    </select>
    <button class="btn btn-copper" style="margin-top:14px;">Save product</button>
</form>
<?php if ($product): ?>
<form method="post" action="<?= e(url('admin/products/'.$product['id'].'/delete')) ?>" onsubmit="return confirm('Delete this product?')">
    <?= csrf_field() ?><button class="btn btn-ghost" style="margin-top:8px;color:var(--danger);">Delete</button>
</form>
<?php endif; ?>
