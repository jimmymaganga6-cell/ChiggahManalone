<form class="card form" method="post" style="max-width:640px;">
    <?= csrf_field() ?>
    <label>Trading name</label><input name="name" value="<?= e($settings['name'] ?? '') ?>">
    <label>Legal name</label><input name="legal_name" value="<?= e($settings['legal_name'] ?? '') ?>">
    <label>Tagline</label><input name="tagline" value="<?= e($settings['tagline'] ?? '') ?>">
    <label>Slogan</label><input name="slogan" value="<?= e($settings['slogan'] ?? '') ?>">
    <label>Phone</label><input name="phone" value="<?= e($settings['phone'] ?? '') ?>">
    <label>Email</label><input name="email" value="<?= e($settings['email'] ?? '') ?>">
    <label>Address</label><input name="address" value="<?= e($settings['address'] ?? '') ?>">
    <label>VAT %</label><input name="tax_rate" value="<?= e($settings['tax_rate'] ?? '18') ?>">
    <button class="btn btn-copper" style="margin-top:12px;">Save settings</button>
</form>
