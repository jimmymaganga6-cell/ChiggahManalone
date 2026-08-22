<?php
$price = (float)$product['selling_price'] - (float)$product['discount'];
$pct = ((float)$product['selling_price'] > 0 && (float)$product['discount'] > 0)
    ? (int) round(((float)$product['discount'] / (float)$product['selling_price']) * 100)
    : 0;
$wished = in_wishlist($product['id']);
$inStock = (int)$product['stock'] > 0;
?>
<article class="card product-card">
    <?php if ($pct > 0): ?><span class="badge-off">-<?= $pct ?>%</span><?php endif; ?>
    <form method="post" action="<?= e(url('wishlist/toggle')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
        <button class="wish-btn <?= $wished ? 'on' : '' ?>" type="submit" aria-label="Wishlist">♥</button>
    </form>
    <a class="media" href="<?= e(url('shop/'.$product['slug'])) ?>">
        <img src="<?= e(product_image($product)) ?>" alt="<?= e($product['name']) ?>">
    </a>
    <span class="stock-pill <?= $inStock ? '' : 'out' ?>"><?= $inStock ? 'In stock' : 'Out of stock' ?></span>
    <h3><a href="<?= e(url('shop/'.$product['slug'])) ?>"><?= e($product['name']) ?></a></h3>
    <p class="specs"><?= e(str_limit($product['specifications'] ?: $product['description'], 70)) ?></p>
    <p class="price">
        <?= money($price) ?>
        <?php if ($product['discount'] > 0): ?><s><?= money($product['selling_price']) ?></s><?php endif; ?>
    </p>
    <div class="product-actions">
        <form method="post" action="<?= e(url('cart/add')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <input type="hidden" name="qty" value="1">
            <button class="btn btn-sm btn-blue btn-block" <?= $inStock ? '' : 'disabled' ?>>Add to Cart</button>
        </form>
        <a class="btn btn-sm btn-outline btn-block" href="<?= e(url('shop/'.$product['slug'])) ?>">Details</a>
    </div>
</article>
