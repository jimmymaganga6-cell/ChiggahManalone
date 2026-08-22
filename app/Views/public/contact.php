<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url()) ?>">Home</a> / Contact</p>
    <h1>Contact</h1>
    <p><?= e(app_config('address')) ?> · <?= e(app_config('phone')) ?></p>
</div></section>
<section class="section">
    <div class="container split">
        <form class="card form" method="post">
            <?= csrf_field() ?>
            <?php if ($m = flash('success')): ?><div class="flash flash-success"><?= e($m) ?></div><?php endif; ?>
            <?php if ($m = flash('error')): ?><div class="flash flash-error"><?= e($m) ?></div><?php endif; ?>
            <h3>Send a message</h3>
            <label>Name</label><input name="name" required>
            <label>Email</label><input type="email" name="email">
            <label>Phone</label><input name="phone">
            <label>Message</label><textarea name="message" required placeholder="How can we help?"></textarea>
            <button class="btn btn-copper btn-block" style="margin-top:16px;">Send message</button>
        </form>
        <div class="card buy-box">
            <h3>Visit / call</h3>
            <p><strong><?= e(app_config('legal_name')) ?></strong><br><?= e(app_config('address')) ?></p>
            <p><a href="tel:<?= e(app_config('phone')) ?>"><?= e(app_config('phone')) ?></a><br>
            <a href="mailto:<?= e(app_config('email')) ?>"><?= e(app_config('email')) ?></a></p>
            <p>
                <a class="btn btn-blue btn-block" href="<?= e(url('quote')) ?>">Request a quote</a>
                <a class="btn btn-outline btn-block" href="<?= e(url('track-repair')) ?>" style="margin-top:8px;">Track a repair</a>
            </p>
        </div>
    </div>
</section>
