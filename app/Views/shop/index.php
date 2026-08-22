<section class="page-hero">
    <div class="container">
        <p class="crumbs"><a href="<?= e(url()) ?>">Home</a> / Shop</p>
        <h1><?= e($title) ?></h1>
        <p>Laptops, phones, desktops, printers, memory, networking and CCTV — priced in TZS.</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="shop-toolbar">
            <a class="chip <?= !$category ? 'is-on' : '' ?>" href="<?= e(url('shop')) ?>">All</a>
            <?php foreach ($categories as $c): ?>
                <a class="chip <?= (($category['slug'] ?? '') === $c['slug']) ? 'is-on' : '' ?>" href="<?= e(url('products/'.$c['slug'])) ?>"><?= e($c['icon'].' '.$c['name']) ?></a>
            <?php endforeach; ?>
        </div>
        <form class="card filter-bar form" method="get">
            <?php if (!empty($category['slug'])): ?><input type="hidden" name="cat" value="<?= e($category['slug']) ?>"><?php endif; ?>
            <div class="form" style="flex:1.4;min-width:200px;"><label>Search</label><input name="q" value="<?= e($q) ?>" placeholder="Name, brand or SKU"></div>
            <div class="form" style="min-width:160px;">
                <label>Brand</label>
                <select name="brand">
                    <option value="0">All brands</option>
                    <?php foreach ($brands as $b): ?>
                        <option value="<?= $b['id'] ?>" <?= $brandId==$b['id']?'selected':'' ?>><?= e($b['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form" style="min-width:160px;">
                <label>Sort</label>
                <select name="sort">
                    <option value="featured" <?= $sort==='featured'?'selected':'' ?>>Featured</option>
                    <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price low–high</option>
                    <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price high–low</option>
                    <option value="name" <?= $sort==='name'?'selected':'' ?>>Name</option>
                </select>
            </div>
            <button class="btn btn-ink">Filter</button>
        </form>
        <?php if ($page['rows']): ?>
            <div class="grid-6">
                <?php foreach ($page['rows'] as $product) { View::partial('product-card', compact('product')); } ?>
            </div>
        <?php else: ?>
            <div class="card empty-state">
                <h3>No products in this view</h3>
                <p class="muted">Try another category or clear the search.</p>
                <a class="btn btn-blue" href="<?= e(url('shop')) ?>">Reset shop</a>
            </div>
        <?php endif; ?>
        <?php if ($page['pages'] > 1): ?>
            <div class="pager">
                <?php for ($i=1;$i<=$page['pages'];$i++): ?>
                    <a class="<?= ((int)input('page', 1) === $i) ? 'is-on' : '' ?>" href="?q=<?= e($q) ?>&brand=<?= $brandId ?>&sort=<?= e($sort) ?>&page=<?= $i ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
