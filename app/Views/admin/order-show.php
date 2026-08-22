<div class="card">
    <h3><?= e($order['code']) ?></h3>
    <p><?= e($order['customer_name']) ?> · <?= e($order['phone']) ?></p>
    <table class="data"><?php foreach ($items as $i): ?>
        <tr><td><?= e($i['product_name']) ?></td><td><?= $i['quantity'] ?></td><td><?= money($i['total']) ?></td></tr>
    <?php endforeach; ?></table>
    <p><strong>Total <?= money($order['total']) ?></strong></p>
    <form method="post" class="form" style="max-width:420px;">
        <?= csrf_field() ?>
        <label>Status</label>
        <select name="status"><?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled'] as $s): ?>
            <option <?= $order['status']===$s?'selected':'' ?>><?= $s ?></option>
        <?php endforeach; ?></select>
        <label>Payment</label>
        <select name="payment_status"><?php foreach (['unpaid','partial','paid','refunded'] as $s): ?>
            <option <?= $order['payment_status']===$s?'selected':'' ?>><?= $s ?></option>
        <?php endforeach; ?></select>
        <button class="btn btn-ink" style="margin-top:10px;">Update</button>
    </form>
</div>
