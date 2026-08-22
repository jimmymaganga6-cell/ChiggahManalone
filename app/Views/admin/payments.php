<div class="split">
    <table class="data"><thead><tr><th>Code</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['code']) ?></td><td><?= money($r['amount']) ?></td><td><?= e($r['method']) ?></td><td><?= e($r['status']) ?></td><td><?= format_date($r['paid_at']) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
    <form class="card form" method="post">
        <?= csrf_field() ?>
        <h3>Log payment</h3>
        <label>Amount</label><input type="number" step="0.01" name="amount" required>
        <label>Method</label>
        <select name="method"><option>cash</option><option>mobile_money</option><option>bank</option><option>card</option><option>online</option></select>
        <label>Reference</label><input name="reference">
        <label>Notes</label><input name="notes">
        <button class="btn btn-ink" style="margin-top:10px;">Save</button>
    </form>
</div>
