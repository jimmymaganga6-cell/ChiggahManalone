<div class="invoice-sheet">
    <div class="invoice-head">
        <div>
            <h2>CHIGGAH MANALONE</h2>
            <p>Hardware & Software Solutions<br><?= e(app_config('address')) ?><br><?= e(app_config('phone')) ?></p>
        </div>
        <div>
            <h3>Invoice <?= e($invoice['code']) ?></h3>
            <p><?= format_date($invoice['created_at']) ?><br>Due <?= format_date($invoice['due_date']) ?></p>
            <p class="badge <?= status_class($invoice['status']) ?>"><?= strtoupper($invoice['status']) ?></p>
        </div>
    </div>
    <p><strong>Customer</strong><br><?= e($customer['name'] ?? 'Walk-in') ?><br><?= e($customer['phone'] ?? '') ?><br><?= e($customer['email'] ?? '') ?></p>
    <table class="data">
        <thead><tr><th>Products / Services</th><th>Qty</th><th>Unit</th><th>Total</th></tr></thead>
        <tbody>
        <?php foreach ($items as $i): ?>
            <tr><td><?= e($i['description']) ?></td><td><?= $i['quantity'] ?></td><td><?= money($i['unit_price']) ?></td><td><?= money($i['total']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p>Subtotal <?= money($invoice['subtotal']) ?><br>
       Discount <?= money($invoice['discount']) ?><br>
       Tax <?= money($invoice['tax']) ?><br>
       <strong>Total <?= money($invoice['total']) ?></strong></p>
    <p>Payment status: <strong><?= strtoupper($invoice['status']) ?></strong> · Paid <?= money($invoice['amount_paid']) ?></p>
</div>
<div class="no-print card" style="max-width:800px;margin:16px auto;">
    <h3>Record payment</h3>
    <form method="post" action="<?= e(url('admin/invoices/'.$invoice['id'].'/pay')) ?>" class="form">
        <?= csrf_field() ?>
        <label>Amount</label><input type="number" step="0.01" name="amount" value="<?= max(0, (float)$invoice['total']-(float)$invoice['amount_paid']) ?>">
        <label>Method</label>
        <select name="method">
            <option value="cash">Cash</option>
            <option value="mobile_money">Mobile Money</option>
            <option value="bank">Bank</option>
            <option value="card">Card</option>
            <option value="online">Online</option>
        </select>
        <label>Reference</label><input name="reference">
        <button class="btn btn-ink" style="margin-top:8px;">Save payment</button>
    </form>
    <?php foreach ($payments as $p): ?>
        <p class="muted"><?= e($p['code']) ?> <?= money($p['amount']) ?> <?= e($p['method']) ?></p>
    <?php endforeach; ?>
</div>
