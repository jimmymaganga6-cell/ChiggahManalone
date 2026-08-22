<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url('shop')) ?>">Shop</a> / Wishlist</p>
    <h1>Wishlist</h1>
    <p>Save hardware you want to buy later.</p>
</div></section>
<section class="section">
    <div class="container">
        <?php if (!$products): ?>
            <div class="card empty-state">
                <h3>Your wishlist is empty</h3>
                <p class="muted">Tap the heart on a product to save it here.</p>
                <a class="btn btn-blue" href="<?= e(url('shop')) ?>">Browse the shop</a>
            </div>
        <?php else: ?>
            <div class="grid-6">
                <?php foreach ($products as $product) { View::partial('product-card', compact('product')); } ?>
            </div>
        <?php endif; ?>
    </div>
</section>
