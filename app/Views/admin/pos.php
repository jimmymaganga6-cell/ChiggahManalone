<form class="card form" method="post" id="posForm">
    <?= csrf_field() ?>
    <label>Walk-in customer name</label><input name="customer_name">
    <label>Payment method</label>
    <select name="payment_method">
        <option value="cash">Cash</option>
        <option value="mobile_money">Mobile Money</option>
        <option value="bank">Bank</option>
        <option value="card">Card</option>
    </select>
    <div id="posLines">
        <div class="grid-2">
            <select name="product_id[]"><?php foreach ($products as $p): ?>
                <option value="<?= $p['id'] ?>"><?= e($p['name']) ?> — <?= money((float)$p['selling_price']-(float)$p['discount']) ?></option>
            <?php endforeach; ?></select>
            <input type="number" name="qty[]" value="1" min="1">
        </div>
    </div>
    <button type="button" class="btn btn-ghost" style="margin-top:10px;" onclick="addLine('posLines')">+ Line</button>
    <button class="btn btn-copper" style="margin-top:12px;">Complete sale</button>
</form>
