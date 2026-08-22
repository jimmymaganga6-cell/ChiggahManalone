<?php
$user = Auth::user();
$first = e(explode(' ', $user['name'] ?? 'there')[0]);
$pipeTotal = max(1, array_sum($pipeline));
?>
<div class="dash-welcome">
    <div>
        <p class="muted" style="margin:0 0 4px;"><?= e($greeting) ?>, <?= $first ?>. <?= date('l, d M Y') ?></p>
        <h2 style="margin:0;">Operations overview</h2>
    </div>
    <div class="dash-actions">
        <a class="btn btn-blue btn-sm" href="<?= e(url('admin/pos')) ?>">New POS sale</a>
        <a class="btn btn-ink btn-sm" href="<?= e(url('admin/repairs/create')) ?>">New repair</a>
        <a class="btn btn-outline btn-sm" href="<?= e(url('admin/quotations')) ?>">Quotes</a>
        <a class="btn btn-outline btn-sm" href="<?= e(url('admin/orders')) ?>">Orders</a>
    </div>
</div>

<div class="kpis">
    <a class="kpi kpi-link" href="<?= e(url('admin/orders')) ?>">
        <span>Today's sales</span>
        <b><?= money($stats['sales_today']) ?></b>
        <small class="hint"><?= (int)$stats['orders_today'] ?> orders today · <?= money($stats['payments_today']) ?> paid in</small>
    </a>
    <a class="kpi kpi-link" href="<?= e(url('admin/reports')) ?>">
        <span>This month</span>
        <b><?= money($stats['sales_month']) ?></b>
        <small class="hint">Last month <?= money($stats['sales_last']) ?></small>
    </a>
    <a class="kpi kpi-link <?= $stats['unpaid_invoices'] ? 'warn' : '' ?>" href="<?= e(url('admin/invoices')) ?>">
        <span>Unpaid invoices</span>
        <b><?= money($stats['unpaid_amount']) ?></b>
        <small class="hint"><?= (int)$stats['unpaid_invoices'] ?> open invoices</small>
    </a>
    <a class="kpi kpi-link <?= $stats['active_repairs'] ? 'info' : '' ?>" href="<?= e(url('admin/repairs')) ?>">
        <span>Workshop queue</span>
        <b><?= (int)$stats['active_repairs'] ?></b>
        <small class="hint">Repairs not yet completed</small>
    </a>
    <a class="kpi kpi-link" href="<?= e(url('admin/projects')) ?>">
        <span>Active projects</span>
        <b><?= (int)$stats['projects'] ?></b>
        <small class="hint"><?= (int)$stats['quotes_open'] ?> quotes waiting</small>
    </a>
    <a class="kpi kpi-link <?= $stats['low_stock'] ? 'danger' : '' ?>" href="<?= e(url('admin/inventory')) ?>">
        <span>Low stock</span>
        <b><?= (int)$stats['low_stock'] ?></b>
        <small class="hint"><?= (int)$stats['orders_open'] ?> orders in progress</small>
    </a>
</div>

<div class="dash-split">
    <div class="card">
        <div class="card-head">
            <h3>Sales (7 days)</h3>
            <a href="<?= e(url('admin/reports')) ?>">Reports →</a>
        </div>
        <canvas id="salesChart" height="130"></canvas>
    </div>
    <div class="card">
        <div class="card-head">
            <h3>Workshop pipeline</h3>
            <a href="<?= e(url('admin/repairs')) ?>">All repairs →</a>
        </div>
        <?php foreach ($pipeline as $st => $n): ?>
            <div class="pipe-row">
                <span><?= e(status_label($st)) ?></span>
                <div class="progress"><i style="width:<?= (int) round($n / $pipeTotal * 100) ?>%"></i></div>
                <b><?= (int)$n ?></b>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="dash-split" style="margin-top:18px;">
    <div class="card">
        <div class="card-head">
            <h3>Latest orders</h3>
            <a href="<?= e(url('admin/orders')) ?>">View all →</a>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Pay</th></tr></thead>
                <tbody>
                <?php foreach ($recentOrders as $o): ?>
                    <tr>
                        <td><a href="<?= e(url('admin/orders/'.$o['id'])) ?>"><?= e($o['code']) ?></a></td>
                        <td><?= e($o['customer_name'] ?: 'Walk-in') ?></td>
                        <td><?= money($o['total']) ?></td>
                        <td><span class="badge <?= status_class($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></td>
                        <td><span class="badge <?= status_class($o['payment_status']) ?>"><?= e(status_label($o['payment_status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$recentOrders): ?><tr><td colspan="5" class="muted">No orders yet.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-head">
            <h3>Needs attention</h3>
        </div>
        <?php if ($low): ?>
            <p class="kicker" style="margin-bottom:8px;">Low stock</p>
            <?php foreach ($low as $p): ?>
                <div class="row-item">
                    <a href="<?= e(url('admin/products')) ?>"><?= e($p['name']) ?></a>
                    <span class="badge danger"><?= (int)$p['stock'] ?> left</span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if ($unpaidInvoices): ?>
            <p class="kicker" style="margin:14px 0 8px;">Unpaid invoices</p>
            <?php foreach ($unpaidInvoices as $inv): ?>
                <div class="row-item">
                    <a href="<?= e(url('admin/invoices/'.$inv['id'])) ?>"><?= e($inv['code']) ?></a>
                    <span><?= money((float)$inv['total'] - (float)$inv['amount_paid']) ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if ($recentQuotes): ?>
            <p class="kicker" style="margin:14px 0 8px;">Open quotes</p>
            <?php foreach ($recentQuotes as $q): ?>
                <div class="row-item">
                    <a href="<?= e(url('admin/quotations/'.$q['id'])) ?>"><?= e($q['code']) ?> · <?= e($q['name']) ?></a>
                    <span class="badge <?= status_class($q['status']) ?>"><?= e(status_label($q['status'])) ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!$low && !$unpaidInvoices && !$recentQuotes): ?>
            <p class="muted">Nothing waiting. Stock, invoices and quotes look clear.</p>
        <?php endif; ?>
    </div>
</div>

<div class="grid-3" style="margin-top:18px;">
    <div class="card">
        <div class="card-head"><h3>Workshop</h3><a href="<?= e(url('admin/repairs')) ?>">All →</a></div>
        <?php foreach ($recentRepairs as $r): ?>
            <div class="row-item">
                <a href="<?= e(url('admin/repairs/'.$r['id'])) ?>"><?= e($r['ticket_number']) ?></a>
                <span class="badge <?= status_class($r['status']) ?>"><?= e(status_label($r['status'])) ?></span>
            </div>
            <p class="muted" style="margin:-4px 0 10px;font-size:.8rem;"><?= e($r['customer_name'] ?: $r['device_type']) ?> · <?= e($r['brand'].' '.$r['model']) ?></p>
        <?php endforeach; ?>
        <?php if (!$recentRepairs): ?><p class="muted">No repair tickets.</p><?php endif; ?>
    </div>
    <div class="card">
        <div class="card-head"><h3>Projects</h3><a href="<?= e(url('admin/projects')) ?>">All →</a></div>
        <?php foreach ($recentProjects as $p): ?>
            <div class="row-item">
                <a href="<?= e(url('admin/projects/'.$p['id'])) ?>"><?= e($p['code'] ?: $p['name']) ?></a>
                <span class="badge <?= status_class($p['status']) ?>"><?= e(status_label($p['status'])) ?></span>
            </div>
            <div class="progress" style="margin:0 0 12px;"><i style="width:<?= max(0, min(100, (int)$p['progress'])) ?>%"></i></div>
        <?php endforeach; ?>
        <?php if (!$recentProjects): ?><p class="muted">No projects yet.</p><?php endif; ?>
    </div>
    <div class="card">
        <div class="card-head"><h3>Support</h3><a href="<?= e(url('admin/support')) ?>">All →</a></div>
        <?php foreach ($openTickets as $t): ?>
            <div class="row-item">
                <a href="<?= e(url('admin/support/'.$t['id'])) ?>"><?= e($t['ticket_number'] ?: $t['subject']) ?></a>
                <span class="badge <?= status_class($t['priority'] ?? 'medium') ?>"><?= e(status_label($t['status'])) ?></span>
            </div>
        <?php endforeach; ?>
        <?php if (!$openTickets): ?><p class="muted">No open support tickets.</p><?php endif; ?>
        <div class="quick-nav">
            <a href="<?= e(url('admin/customers')) ?>">Customers</a>
            <a href="<?= e(url('admin/payments')) ?>">Payments</a>
            <a href="<?= e(url('admin/cctv')) ?>">CCTV jobs</a>
            <a href="<?= e(url('admin/networking')) ?>">Networks</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('salesChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode(array_column($salesSeries, 'label')) ?>,
    datasets: [{
      label: 'Sales TZS',
      data: <?= json_encode(array_map('floatval', array_column($salesSeries, 'value'))) ?>,
      borderColor: '#2563eb',
      backgroundColor: 'rgba(37,99,235,.12)',
      tension: .4,
      fill: true,
      pointRadius: 3,
      pointBackgroundColor: '#1d4ed8',
      borderWidth: 2
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, ticks: { callback: (v) => Number(v).toLocaleString() }, grid: { color: '#eef2f7' } },
      x: { grid: { display: false } }
    }
  }
});
</script>
