<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url()) ?>">Home</a> / Track repair</p>
    <h1>Track a Repair</h1>
    <p>Enter your ticket number (for example RP-000001).</p>
</div></section>
<section class="section">
    <div class="narrow">
        <?php if ($m = flash('error')): ?><div class="flash flash-error"><?= e($m) ?></div><?php endif; ?>
        <form class="card form" method="post">
            <?= csrf_field() ?>
            <label>Repair ticket number</label>
            <input name="ticket" value="<?= e($q) ?>" placeholder="RP-000001" required>
            <button class="btn btn-ink btn-block" style="margin-top:12px;">Check status</button>
        </form>
        <?php if ($ticket): ?>
            <div class="card" style="margin-top:18px;">
                <h3><?= e($ticket['ticket_number']) ?></h3>
                <p><?= e($ticket['device_type']) ?> · <?= e($ticket['brand']) ?> <?= e($ticket['model']) ?></p>
                <p>Status: <span class="badge <?= status_class($ticket['status']) ?>"><?= e(status_label($ticket['status'])) ?></span></p>
                <p class="muted"><?= e($ticket['problem']) ?></p>
                <ul class="timeline">
                    <?php foreach ($logs as $log): ?>
                        <li><strong><?= e(status_label($log['status'])) ?></strong> · <?= format_date($log['created_at'], 'd M Y H:i') ?><br><span class="muted"><?= e($log['note']) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</section>
