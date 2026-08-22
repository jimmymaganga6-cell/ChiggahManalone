<div class="kpis">
    <div class="kpi"><span>Orders</span><b><?= (int)$stats['orders'] ?></b></div>
    <div class="kpi"><span>Active repairs</span><b><?= (int)$stats['repairs'] ?></b></div>
    <div class="kpi"><span>Projects</span><b><?= (int)$stats['projects'] ?></b></div>
    <div class="kpi"><span>Open invoices</span><b><?= (int)$stats['invoices'] ?></b></div>
</div>
<div class="grid-2">
    <div class="card">
        <h3>Recent repairs</h3>
        <?php foreach ($repairs as $r): ?>
            <p><a href="<?= e(url('account/repairs/'.$r['id'])) ?>"><?= e($r['ticket_number']) ?></a>
                <span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></p>
        <?php endforeach; ?>
        <?php if (!$repairs): ?><p class="muted">No repairs yet. <a href="<?= e(url('book-service')) ?>">Book a service</a></p><?php endif; ?>
    </div>
    <div class="card">
        <h3>Recent orders</h3>
        <?php foreach ($orders as $o): ?>
            <p><a href="<?= e(url('account/orders/'.$o['id'])) ?>"><?= e($o['code']) ?></a>
                <?= money($o['total']) ?>
                <span class="badge <?= status_class($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></p>
        <?php endforeach; ?>
        <?php if (!$orders): ?><p class="muted">No orders yet. <a href="<?= e(url('shop')) ?>">Shop now</a></p><?php endif; ?>
    </div>
</div>
<div class="card" style="margin-top:18px;">
    <h3>Notifications</h3>
    <?php foreach ($notes as $n): ?>
        <p><strong><?= e($n['title']) ?></strong><br><span class="muted"><?= e($n['message']) ?></span></p>
    <?php endforeach; ?>
    <?php if (!$notes): ?><p class="muted">You’re all caught up.</p><?php endif; ?>
</div>
