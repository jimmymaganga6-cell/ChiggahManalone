<form class="card form" method="post">
    <?= csrf_field() ?>
    <label>Customer</label>
    <select name="customer_id"><?php foreach ($customers as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
    <label>Due date</label><input type="date" name="due_date" value="<?= today() ?>">
    <label>Discount</label><input type="number" name="discount" value="0">
    <div id="invItems">
        <div class="grid-2">
            <input name="item_desc[]" placeholder="Description" required>
            <div class="grid-2">
                <input type="number" name="item_qty[]" value="1">
                <input type="number" step="0.01" name="item_price[]" placeholder="Price">
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-ghost" onclick="addLine('invItems', this.previousElementSibling.innerHTML)">+ Line</button>
    <label>Notes</label><textarea name="notes"></textarea>
    <button class="btn btn-copper" style="margin-top:12px;">Create invoice</button>
</form>
