<div class="card">
    <h3><?= e($order['code']) ?></h3>
    <p>Status <span class="badge <?= status_class($order['status']) ?>"><?= e(status_label($order['status'])) ?></span>
        · Payment <?= e($order['payment_status']) ?></p>
    <table class="data">
        <?php foreach ($items as $i): ?>
            <tr><td><?= e($i['product_name']) ?></td><td><?= $i['quantity'] ?></td><td><?= money($i['total']) ?></td></tr>
        <?php endforeach; ?>
    </table>
    <p><strong>Total <?= money($order['total']) ?></strong></p>
</div>
