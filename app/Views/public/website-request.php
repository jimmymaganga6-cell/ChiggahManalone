<section class="page-hero"><div class="container">
    <p class="crumbs"><a href="<?= e(url('services')) ?>">Services</a> / Website request</p>
    <h1>Website Development Request</h1>
    <p>Tell us the site you need. We’ll come back with a quotation in TZS.</p>
</div></section>
<section class="section">
    <div class="narrow">
        <?php if ($m = flash('success')): ?><div class="flash flash-success"><?= e($m) ?></div><?php endif; ?>
        <form class="card form" method="post">
            <?= csrf_field() ?>
            <label>Client name</label><input name="client_name" required>
            <label>Company</label><input name="company">
            <label>Phone</label><input name="phone" required>
            <label>Email</label><input type="email" name="email" required>
            <label>Website type</label>
            <select name="website_type">
                <option>Corporate</option><option>E-commerce</option><option>Portal</option><option>Blog</option><option>Landing page</option>
            </select>
            <label>Required features</label><textarea name="features"></textarea>
            <label><input type="checkbox" name="domain_required" value="1"> Domain required?</label>
            <label><input type="checkbox" name="hosting_required" value="1"> Hosting required?</label>
            <label>Budget (TZS)</label><input type="number" name="budget" min="0">
            <label>Deadline</label><input type="date" name="deadline">
            <button class="btn btn-copper btn-block" style="margin-top:16px;">Submit request</button>
        </form>
    </div>
</section>
