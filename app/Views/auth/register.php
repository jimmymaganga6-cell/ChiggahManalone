<h2>Create your account</h2>
<?php if ($m = flash('error')): ?><div class="flash flash-error"><?= e($m) ?></div><?php endif; ?>
<p class="muted">You need an account to checkout and track orders.</p>
<form class="form" method="post">
    <?= csrf_field() ?>
    <label>Full name</label><input name="name" required>
    <label>Email</label><input type="email" name="email" required>
    <label>Phone</label><input name="phone">
    <label>Company</label><input name="company">
    <label>City</label><input name="city">
    <label>Address</label><input name="address">
    <label>Password</label><input type="password" name="password" required minlength="6">
    <button class="btn btn-copper btn-block" style="margin-top:16px;">Register</button>
</form>
<p class="muted" style="margin-top:14px;">Already registered? <a href="<?= e(url('login')) ?>">Sign in</a></p>
