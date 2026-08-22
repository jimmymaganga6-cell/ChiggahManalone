<div class="card">
    <h3><?= e($project['name']) ?></h3>
    <p><?= e($project['code']) ?> · <?= e($project['type']) ?> · <?= e(status_label($project['status'])) ?></p>
    <div class="progress"><i style="width:<?= (int)$project['progress'] ?>%"></i></div>
    <p><?= nl2br(e($project['requirements'])) ?></p>
    <h4>Tasks</h4>
    <?php foreach ($tasks as $t): ?><p><?= e($t['title']) ?> — <?= e($t['status']) ?></p><?php endforeach; ?>
    <h4>Milestones</h4>
    <?php foreach ($miles as $m): ?><p><?= e($m['title']) ?> — <?= e($m['status']) ?></p><?php endforeach; ?>
</div>
