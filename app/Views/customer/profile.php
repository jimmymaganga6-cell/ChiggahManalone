<form class="card form" method="post" style="max-width:560px;">
    <?= csrf_field() ?>
    <label>Name</label><input name="name" value="<?= e($user['name']) ?>" required>
    <label>Phone</label><input name="phone" value="<?= e($user['phone']) ?>">
    <label>Company</label><input name="company" value="<?= e($customer['company'] ?? '') ?>">
    <label>City</label><input name="city" value="<?= e($customer['city'] ?? '') ?>">
    <label>Address</label><input name="address" value="<?= e($customer['address'] ?? '') ?>">
    <label>New password (optional)</label><input type="password" name="password">
    <button class="btn btn-ink" style="margin-top:12px;">Save profile</button>
</form>
