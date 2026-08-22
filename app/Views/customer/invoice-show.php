<div class="invoice-sheet">
    <div class="invoice-head">
        <div>
            <h2>CHIGGAH MANALONE</h2>
            <p>Hardware & Software Solutions</p>
        </div>
        <div>
            <h3>Invoice <?= e($invoice['code']) ?></h3>
            <p><?= format_date($invoice['created_at']) ?></p>
            <p class="badge <?= status_class($invoice['status']) ?>"><?= strtoupper($invoice['status']) ?></p>
        </div>
    </div>
    <p><strong>Customer</strong><br><?= e($customer['name'] ?? '') ?><br><?= e($customer['phone'] ?? '') ?><br><?= e($customer['email'] ?? '') ?></p>
    <table class="data">
        <thead><tr><th>Description</th><th>Qty</th><th>Unit</th><th>Total</th></tr></thead>
        <tbody>
        <?php foreach ($items as $i): ?>
            <tr><td><?= e($i['description']) ?></td><td><?= $i['quantity'] ?></td><td><?= money($i['unit_price']) ?></td><td><?= money($i['total']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p>Subtotal <?= money($invoice['subtotal']) ?><br>
    Discount <?= money($invoice['discount']) ?><br>
    Tax <?= money($invoice['tax']) ?><br>
    <strong>Total <?= money($invoice['total']) ?></strong><br>
    Paid <?= money($invoice['amount_paid']) ?></p>
</div>
