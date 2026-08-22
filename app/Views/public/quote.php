<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url()) ?>">Home</a> / Quote</p>
    <h1>Request a Quote</h1>
    <p>What do you need? We reply with a formal quotation in TZS.</p>
</div></section>
<section class="section">
    <div class="narrow">
        <?php if ($m = flash('success')): ?><div class="flash flash-success"><?= e($m) ?></div><?php endif; ?>
        <form class="card form" method="post">
            <?= csrf_field() ?>
            <label>Full name</label><input name="name" required>
            <label>Phone</label><input name="phone" required>
            <label>Email</label><input type="email" name="email">
            <label>What do you need?</label>
            <div class="radio-grid">
                <?php foreach ($types as $val => $label): ?>
                    <label><input type="radio" name="service_type" value="<?= e($val) ?>" <?= $val==='software'?'checked':'' ?>> <?= e($label) ?></label>
                <?php endforeach; ?>
            </div>
            <label>Requirements</label>
            <textarea name="requirements" placeholder="Describe the job, location, timeline and budget if you have one." required></textarea>
            <button class="btn btn-copper btn-block" style="margin-top:16px;">Submit quote request</button>
        </form>
    </div>
</section>
