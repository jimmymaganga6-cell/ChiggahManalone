<div class="split">
    <table class="data"><thead><tr><th>Name</th><th>Contact</th><th>Phone</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e($r['contact_person']) ?></td><td><?= e($r['phone']) ?></td></tr><?php endforeach; ?>
    </tbody></table>
    <form class="card form" method="post">
        <?= csrf_field() ?>
        <h3>Add supplier</h3>
        <label>Name</label><input name="name" required>
        <label>Contact</label><input name="contact_person">
        <label>Phone</label><input name="phone">
        <label>Email</label><input type="email" name="email">
        <label>Address</label><input name="address">
        <button class="btn btn-ink" style="margin-top:10px;">Save</button>
    </form>
</div>
