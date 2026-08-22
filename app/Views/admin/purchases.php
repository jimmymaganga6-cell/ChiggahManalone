<div class="split">
    <table class="data"><thead><tr><th>PO</th><th>Supplier</th><th>Total</th><th>Date</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['code']) ?></td><td><?= e($r['supplier_name']) ?></td><td><?= money($r['total']) ?></td><td><?= format_date($r['purchased_at']) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
    <form class="card form" method="post">
        <?= csrf_field() ?>
        <h3>Receive stock</h3>
        <label>Supplier</label>
        <select name="supplier_id"><?php foreach ($suppliers as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select>
        <label>Product</label>
        <select name="product_id"><?php foreach ($products as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option><?php endforeach; ?></select>
        <label>Qty</label><input type="number" name="quantity" required>
        <label>Unit cost</label><input type="number" step="0.01" name="unit_cost" required>
        <label>Date</label><input type="date" name="purchased_at" value="<?= today() ?>">
        <label>Notes</label><input name="notes">
        <button class="btn btn-ink" style="margin-top:10px;">Record purchase</button>
    </form>
</div>
