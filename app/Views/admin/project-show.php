<div class="split">
    <div class="card">
        <h3><?= e($project['code']) ?> — <?= e($project['name']) ?></h3>
        <p><?= e($project['type']) ?> · <?= e($project['client_name']) ?> · <?= e($project['developer']) ?></p>
        <div class="progress"><i style="width:<?= (int)$project['progress'] ?>%"></i></div>
        <p><?= nl2br(e($project['requirements'])) ?></p>
        <h4>Tasks</h4>
        <?php foreach ($tasks as $t): ?><p><?= e($t['title']) ?> — <?= e($t['status']) ?></p><?php endforeach; ?>
        <form method="post" action="<?= e(url('admin/projects/'.$project['id'].'/task')) ?>" class="form">
            <?= csrf_field() ?>
            <label>New task</label><input name="title" required>
            <label>Due</label><input type="date" name="due_date">
            <button class="btn btn-sm btn-ghost">Add task</button>
        </form>
        <h4>Milestones</h4>
        <?php foreach ($miles as $m): ?><p><?= e($m['title']) ?> · <?= format_date($m['due_date']) ?></p><?php endforeach; ?>
        <h4>Communication</h4>
        <?php foreach ($comms as $c): ?><p><strong><?= e($c['name']) ?></strong> <?= e($c['message']) ?></p><?php endforeach; ?>
    </div>
    <form class="card form" method="post">
        <?= csrf_field() ?>
        <label>Status</label>
        <select name="status"><?php foreach ($statuses as $s): ?>
            <option value="<?= $s ?>" <?= $project['status']===$s?'selected':'' ?>><?= e(status_label($s)) ?></option>
        <?php endforeach; ?></select>
        <label>Progress %</label><input type="number" name="progress" min="0" max="100" value="<?= (int)$project['progress'] ?>">
        <label>Budget</label><input type="number" name="budget" value="<?= e($project['budget']) ?>">
        <label>Developer</label>
        <select name="developer_id"><?php foreach ($devs as $d): ?>
            <option value="<?= $d['id'] ?>" <?= $project['developer_id']==$d['id']?'selected':'' ?>><?= e($d['name']) ?></option>
        <?php endforeach; ?></select>
        <label>Message</label><textarea name="message"></textarea>
        <label>Milestone</label><input name="milestone_title">
        <label>Milestone due</label><input type="date" name="milestone_due">
        <button class="btn btn-ink" style="margin-top:10px;">Update project</button>
    </form>
</div>
