<div class="card">
    <h3><?= e($customer['name']) ?></h3>
    <p><?= e($customer['email']) ?> · <?= e($customer['phone']) ?><br><?= e($customer['company']) ?> · <?= e($customer['city']) ?></p>
</div>
<div class="grid-3" style="margin-top:16px;">
    <div class="card"><h4>Orders</h4><?php foreach ($orders as $o): ?><p><?= e($o['code']) ?> <?= money($o['total']) ?></p><?php endforeach; ?></div>
    <div class="card"><h4>Repairs</h4><?php foreach ($repairs as $r): ?><p><?= e($r['ticket_number']) ?></p><?php endforeach; ?></div>
    <div class="card"><h4>Projects</h4><?php foreach ($projects as $p): ?><p><?= e($p['code']) ?> <?= e($p['name']) ?></p><?php endforeach; ?></div>
</div>
