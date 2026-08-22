<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url('services')) ?>">Services</a> / Mobile app</p>
    <h1>Mobile App Development</h1>
    <p>Android, iOS, Flutter / React Native — with backend, API and deployment.</p>
</div></section>
<section class="section">
    <div class="narrow">
        <?php if ($msg = flash('success')): ?><div class="flash flash-success"><?= e($msg) ?></div><?php endif; ?>
        <form class="card form" method="post">
            <?= csrf_field() ?>
            <label>Project / client name</label><input name="name" required>
            <label>Platforms</label>
            <div class="radio-grid">
                <?php foreach (['Android','iOS','Flutter / React Native'] as $p): ?>
                    <label><input type="checkbox" name="platforms[]" value="<?= e($p) ?>"> <?= e($p) ?></label>
                <?php endforeach; ?>
            </div>
            <label>Stack preference</label>
            <select name="stack">
                <option>Flutter</option><option>React Native</option><option>Native Android</option><option>Not sure</option>
            </select>
            <label>Modules</label>
            <div class="radio-grid">
                <?php foreach (['UI/UX','Backend','API','Database','Testing','Deployment','Maintenance'] as $mod): ?>
                    <label><input type="checkbox" name="modules[]" value="<?= e($mod) ?>"> <?= e($mod) ?></label>
                <?php endforeach; ?>
            </div>
            <label>Budget (TZS)</label><input type="number" name="budget">
            <label>Deadline</label><input type="date" name="deadline">
            <label>Notes</label><textarea name="notes"></textarea>
            <button class="btn btn-copper btn-block" style="margin-top:16px;">Submit app inquiry</button>
        </form>
    </div>
</section>
