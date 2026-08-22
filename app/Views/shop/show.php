<?php $price = (float)$product['selling_price'] - (float)$product['discount']; $inStock = (int)$product['stock'] > 0; ?>
<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url('shop')) ?>">Shop</a> / <?= e($product['category_name']) ?></p>
    <h1><?= e($product['name']) ?></h1>
</div></section>
<section class="section">
    <div class="container split">
        <div>
            <div class="card pdp-media">
                <img src="<?= e(product_image($product)) ?>" alt="<?= e($product['name']) ?>">
            </div>
            <div class="card" style="margin-top:16px;">
                <h3>Specifications</h3>
                <p><?= nl2br(e($product['specifications'] ?: 'Ask the counter for the latest spec sheet.')) ?></p>
                <?php if ($product['description']): ?>
                    <h3>Overview</h3>
                    <p><?= nl2br(e($product['description'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <aside class="card buy-box">
            <p class="chip"><?= e($product['brand_name']) ?> · <?= e($product['model'] ?: '—') ?></p>
            <p class="price" style="margin:14px 0 8px;">
                <?php if ($product['discount']>0): ?><s><?= money($product['selling_price']) ?></s><?php endif; ?>
                <?= money($price) ?>
            </p>
            <p class="stock-pill <?= $inStock ? '' : 'out' ?>"><?= $inStock ? (int)$product['stock'].' in stock' : 'Out of stock' ?></p>
            <p class="muted">SKU <?= e($product['sku']) ?><?php if ($product['serial_number']): ?> · SN <?= e($product['serial_number']) ?><?php endif; ?><br>Warranty: <?= e($product['warranty'] ?: 'Ask in store') ?></p>
            <form method="post" action="<?= e(url('cart/add')) ?>" class="form">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <label>Quantity</label>
                <div class="qty-box">
                    <button type="button" class="qty-btn" data-delta="-1" aria-label="Decrease">−</button>
                    <input class="qty-input" type="number" name="qty" value="1" min="1" max="<?= max(1,(int)$product['stock']) ?>">
                    <button type="button" class="qty-btn" data-delta="1" aria-label="Increase">+</button>
                </div>
                <button class="btn btn-copper btn-block" style="margin-top:16px;" <?= $inStock?'':'disabled' ?>>Add to cart</button>
            </form>
            <p class="muted" style="margin-top:14px;font-size:.85rem;">Sign in at checkout so the order is saved under My Orders.</p>
        </aside>
    </div>
    <?php if ($related): ?>
        <div class="container" style="margin-top:40px;">
            <div class="section-head"><h2>Related products</h2></div>
            <div class="grid-4">
                <?php foreach ($related as $product) { View::partial('product-card', compact('product')); } ?>
            </div>
        </div>
    <?php endif; ?>
</section>
