<p>Total recorded: <strong><?= money($total) ?></strong></p>
<div class="split">
    <table class="data"><thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Amount</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
        <tr><td><?= format_date($r['expense_date']) ?></td><td><?= e($r['category']) ?></td><td><?= e($r['description']) ?></td><td><?= money($r['amount']) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
    <form class="card form" method="post">
        <?= csrf_field() ?>
        <h3>Add expense</h3>
        <label>Category</label>
        <select name="category">
            <?php foreach (['Product purchases','Salaries','Transport','Internet','Electricity','Equipment','Office expenses','Other'] as $c): ?>
                <option><?= $c ?></option>
            <?php endforeach; ?>
        </select>
        <label>Description</label><input name="description" required>
        <label>Amount</label><input type="number" step="0.01" name="amount" required>
        <label>Date</label><input type="date" name="expense_date" value="<?= today() ?>">
        <button class="btn btn-ink" style="margin-top:10px;">Save</button>
    </form>
</div>
