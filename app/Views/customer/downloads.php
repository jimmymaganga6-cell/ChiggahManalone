<?php if (!$docs): ?><p class="muted">No project files yet.</p><?php endif; ?>
<?php foreach ($docs as $d): ?>
    <p class="card"><strong><?= e($d['title']) ?></strong> — <?= e($d['project_name']) ?><br>
    <?php if ($d['file_path']): ?><a href="<?= e(asset($d['file_path'])) ?>">Download</a><?php endif; ?></p>
<?php endforeach; ?>
