<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url('shop')) ?>">Shop</a> / Cart</p>
    <h1>Your cart</h1>
</div></section>
<section class="section">
    <div class="container">
        <?php if ($m = flash('success')): ?><div class="flash flash-success"><?= e($m) ?></div><?php endif; ?>
        <?php if (!$items): ?>
            <div class="card empty-state">
                <h3>Your cart is empty</h3>
                <p class="muted">Add laptops, phones, networking or CCTV from the shop.</p>
                <a class="btn btn-blue" href="<?= e(url('shop')) ?>">Continue shopping</a>
            </div>
        <?php else: ?>
            <div class="split">
                <div class="table-wrap">
                    <table class="data" id="cartTable" data-update="<?= e(url('cart/update')) ?>">
                        <thead><tr><th>Product</th><th>Unit price</th><th>Qty</th><th>Total</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr class="cart-row" data-id="<?= (int)$item['id'] ?>" data-unit="<?= (float)$item['price'] ?>">
                                <td><strong><?= e($item['name']) ?></strong><br><small class="muted"><?= e($item['sku']) ?></small></td>
                                <td><?= money($item['price']) ?></td>
                                <td>
                                    <div class="qty-box">
                                        <button type="button" class="qty-btn" data-delta="-1" aria-label="Decrease">−</button>
                                        <input class="qty-input" type="number" name="qty" value="<?= (int)$item['qty'] ?>" min="1" step="1">
                                        <button type="button" class="qty-btn" data-delta="1" aria-label="Increase">+</button>
                                    </div>
                                </td>
                                <td class="line-total"><?= money($item['price'] * $item['qty']) ?></td>
                                <td>
                                    <form method="post" action="<?= e(url('cart/remove')) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                        <button class="btn btn-sm btn-ghost">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <aside class="card buy-box">
                    <h3>Order summary</h3>
                    <div class="summary-row"><span>Subtotal</span><strong id="cartSubtotal"><?= money($total) ?></strong></div>
                    <div class="summary-row"><span>VAT <?= e((string) app_config('tax_rate', 18)) ?>%</span><span>Added at checkout</span></div>
                    <p class="muted" style="font-size:.85rem;">Delivery is arranged after the sales team confirms the order.</p>
                    <a class="btn btn-blue btn-block" href="<?= e(url('checkout')) ?>"><?= Auth::check() ? 'Proceed to checkout' : 'Sign in to checkout' ?></a>
                    <p style="text-align:center;margin-top:12px;"><a href="<?= e(url('shop')) ?>">Continue shopping</a></p>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>
