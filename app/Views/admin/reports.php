<form class="card form" method="get" style="display:flex;gap:10px;align-items:end;margin-bottom:16px;">
    <div><label>From</label><input type="date" name="from" value="<?= e($from) ?>"></div>
    <div><label>To</label><input type="date" name="to" value="<?= e($to) ?>"></div>
    <button class="btn btn-ink">Run</button>
</form>
<div class="kpis">
    <div class="kpi"><span>Product sales</span><b><?= money($sales) ?></b></div>
    <div class="kpi"><span>Repair revenue</span><b><?= money($repairRev) ?></b></div>
    <div class="kpi"><span>Development</span><b><?= money($projectRev) ?></b></div>
    <div class="kpi"><span>Networking</span><b><?= money($netRev) ?></b></div>
    <div class="kpi"><span>CCTV</span><b><?= money($cctvRev) ?></b></div>
    <div class="kpi"><span>Expenses</span><b><?= money($expenses) ?></b></div>
</div>
<div class="card" style="margin-bottom:16px;">
    <h3>Profit</h3>
    <p>Revenue <?= money($revenue) ?> − Expenses <?= money($expenses) ?> = <strong><?= money($profit) ?></strong></p>
</div>
<div class="grid-2">
    <div class="card">
        <h3>Repairs</h3>
        <p>Received <?= (int)$repairsReceived ?> · Completed <?= (int)$repairsDone ?> · Pending <?= (int)$pendingRepairs ?></p>
        <h3>Development</h3>
        <p>Active <?= (int)$activeProj ?> · Completed <?= (int)$doneProj ?> · Delayed <?= (int)$delayed ?></p>
    </div>
    <div class="card">
        <h3>Inventory</h3>
        <p>Low stock</p>
        <?php foreach ($low as $p): ?><p><?= e($p['name']) ?> (<?= (int)$p['stock'] ?>)</p><?php endforeach; ?>
        <p>Out of stock</p>
        <?php foreach ($out as $p): ?><p><?= e($p['name']) ?></p><?php endforeach; ?>
    </div>
</div>
