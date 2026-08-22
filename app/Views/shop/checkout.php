<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url('cart')) ?>">Cart</a> / Checkout</p>
    <h1>Checkout</h1>
</div></section>
<section class="section">
    <div class="container split">
        <form class="card form" method="post">
            <?= csrf_field() ?>
            <h3>Delivery details</h3>
            <p class="muted">Signed in as <?= e($user['email'] ?? '') ?>. This order will appear under <a href="<?= e(url('account/orders')) ?>">My Orders</a>.</p>
            <label>Name</label><input name="name" value="<?= e($user['name'] ?? '') ?>" required>
            <label>Phone</label><input name="phone" value="<?= e($user['phone'] ?? '') ?>" required>
            <label>Email</label><input type="email" name="email" value="<?= e($user['email'] ?? '') ?>" required readonly>
            <label>Delivery address</label><textarea name="address" required placeholder="Street, area, city"><?= e($customer['address'] ?? '') ?></textarea>
            <label>Payment method</label>
            <div class="radio-grid">
                <label><input type="radio" name="payment_method" value="cash" checked> Cash</label>
                <label><input type="radio" name="payment_method" value="mobile_money"> Mobile Money</label>
                <label><input type="radio" name="payment_method" value="bank"> Bank</label>
                <label><input type="radio" name="payment_method" value="card"> Card</label>
            </div>
            <button class="btn btn-copper btn-block" style="margin-top:18px;">Place order</button>
        </form>
        <aside class="card buy-box">
            <h3>Order summary</h3>
            <?php foreach ($items as $item): ?>
                <div class="summary-row"><span><?= e($item['name']) ?> × <?= $item['qty'] ?></span><span><?= money($item['price']*$item['qty']) ?></span></div>
            <?php endforeach; ?>
            <div class="summary-row"><span>Subtotal</span><span><?= money($total) ?></span></div>
            <div class="summary-row"><span>VAT <?= app_config('tax_rate', 18) ?>%</span><span><?= money($total * ((float)app_config('tax_rate', 18)/100)) ?></span></div>
            <div class="summary-row total"><span>Total</span><span><?= money($total * (1 + (float)app_config('tax_rate', 18)/100)) ?></span></div>
        </aside>
    </div>
</section>
