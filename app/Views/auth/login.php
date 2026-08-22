<h2>Welcome back</h2>
<?php if ($m = flash('error')): ?><div class="flash flash-error"><?= e($m) ?></div><?php endif; ?>
<p class="muted">Sign in to place orders and view them later under My Orders.</p>
<form class="form" method="post">
    <?= csrf_field() ?>
    <label>Email</label><input type="email" name="email" value="<?= e(old('email')) ?>" required>
    <label>Password</label><input type="password" name="password" required>
    <button class="btn btn-copper btn-block" style="margin-top:16px;">Sign in</button>
</form>
<p class="muted" style="margin-top:14px;">No account? <a href="<?= e(url('register')) ?>">Create one</a></p>
<p class="muted">Staff: use your work email. Demo customer: customer@demo.com / password</p>
