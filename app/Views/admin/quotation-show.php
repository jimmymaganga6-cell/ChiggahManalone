<div class="card">
    <h3><?= e($quote['code']) ?></h3>
    <p><?= e($quote['name']) ?> · <?= e($quote['phone']) ?> · <?= e($quote['email']) ?></p>
    <p>Need: <strong><?= e($quote['service_type']) ?></strong></p>
    <p><?= nl2br(e($quote['requirements'])) ?></p>
    <form method="post" class="form">
        <?= csrf_field() ?>
        <label>Status</label>
        <select name="status">
            <?php foreach (['new','quoted','approved','rejected','converted'] as $s): ?>
                <option <?= $quote['status']===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <div id="qItems">
            <?php if ($items): foreach ($items as $i): ?>
                <div class="grid-2" style="margin-top:8px;">
                    <input name="item_desc[]" value="<?= e($i['description']) ?>" placeholder="Description">
                    <div class="grid-2">
                        <input type="number" name="item_qty[]" value="<?= $i['quantity'] ?>">
                        <input type="number" step="0.01" name="item_price[]" value="<?= $i['unit_price'] ?>">
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="grid-2" style="margin-top:8px;">
                    <input name="item_desc[]" placeholder="Line description">
                    <div class="grid-2">
                        <input type="number" name="item_qty[]" value="1">
                        <input type="number" step="0.01" name="item_price[]" placeholder="Unit price">
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <button type="button" class="btn btn-ghost" onclick="addLine('qItems', `<input name='item_desc[]' placeholder='Description'><div class='grid-2'><input type='number' name='item_qty[]' value='1'><input type='number' step='0.01' name='item_price[]'></div>`)">+ Item</button>
        <p>Current total <?= money($quote['total']) ?></p>
        <button class="btn btn-copper">Save quotation</button>
    </form>
</div>
