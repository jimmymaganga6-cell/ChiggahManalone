<div class="split">
    <div>
        <table class="data">
            <thead><tr><th>Product</th><th>Stock</th><th>Low</th></tr></thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr class="<?= $p['stock']<=$p['low_stock']?'':'' ?>">
                    <td><?= e($p['name']) ?></td>
                    <td><?= (int)$p['stock'] ?></td>
                    <td><?= (int)$p['low_stock'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <form class="card form" method="post">
        <?= csrf_field() ?>
        <h3>Adjust stock</h3>
        <label>Product</label>
        <select name="product_id"><?php foreach ($products as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option><?php endforeach; ?></select>
        <label>Type</label>
        <select name="type"><option value="in">Stock in</option><option value="out">Stock out</option><option value="adjust">Set quantity</option></select>
        <label>Quantity</label><input type="number" name="quantity" required>
        <label>Reference</label><input name="reference">
        <label>Note</label><input name="note">
        <button class="btn btn-ink" style="margin-top:10px;">Save movement</button>
        <h4 style="margin-top:20px;">Recent movements</h4>
        <?php foreach ($tx as $t): ?>
            <p class="muted"><?= e($t['name']) ?> · <?= e($t['type']) ?> <?= (int)$t['quantity'] ?></p>
        <?php endforeach; ?>
    </form>
</div>
