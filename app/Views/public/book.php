<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url('services')) ?>">Services</a> / Book</p>
    <h1>Book a Service</h1>
    <p>Schedule repair, installation or a site survey.</p>
</div></section>
<section class="section">
    <div class="narrow">
        <?php if ($m = flash('success')): ?><div class="flash flash-success"><?= e($m) ?></div><?php endif; ?>
        <form class="card form" method="post">
            <?= csrf_field() ?>
            <label>Full name</label><input name="name" required>
            <label>Phone</label><input name="phone" required>
            <label>Email</label><input type="email" name="email">
            <label>Service</label>
            <select name="service_type" required>
                <?php foreach ($services as $s): ?>
                    <option value="<?= e($s['name']) ?>"><?= e($s['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <label>Preferred date</label><input type="date" name="preferred_date">
            <label>Details</label><textarea name="message"></textarea>
            <button class="btn btn-copper btn-block" style="margin-top:16px;">Book service</button>
        </form>
    </div>
</section>
