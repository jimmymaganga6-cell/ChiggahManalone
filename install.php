<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$step = $_GET['step'] ?? 'form';
$error = '';
$ok = '';

if (method() === 'POST' && ($_POST['action'] ?? '') === 'install') {
    csrf_verify();
    $host = trim($_POST['host'] ?? '127.0.0.1');
    $port = trim($_POST['port'] ?? '3306');
    $name = trim($_POST['name'] ?? 'chiggah_manalone');
    $user = trim($_POST['user'] ?? 'root');
    $pass = (string) ($_POST['pass'] ?? '');
    $adminEmail = trim($_POST['admin_email'] ?? 'admin@chiggahmanalone.co.tz');
    $adminPass = $_POST['admin_pass'] ?? 'Admin@12345';

    try {
        $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $dbName = preg_replace('/[^a-zA-Z0-9_]/', '', $name);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbName`");

        $runSql = static function (PDO $pdo, string $file): void {
            $sql = file_get_contents($file);
            $sql = preg_replace('/^\s*--.*$/m', '', $sql);
            foreach (array_filter(array_map('trim', explode(';', (string) $sql))) as $stmt) {
                if ($stmt !== '') {
                    $pdo->exec($stmt);
                }
            }
        };
        $runSql($pdo, __DIR__ . '/database/schema.sql');
        $runSql($pdo, __DIR__ . '/database/seed.sql');

        $hash = password_hash($adminPass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET email = ?, password = ? WHERE id = 1');
        $stmt->execute([$adminEmail, $hash]);

        $cfg = "<?php\nreturn [\n    'host'     => " . var_export($host, true) . ",\n    'port'     => " . var_export($port, true) . ",\n    'name'     => " . var_export($dbName, true) . ",\n    'user'     => " . var_export($user, true) . ",\n    'pass'     => " . var_export($pass, true) . ",\n    'charset'  => 'utf8mb4',\n];\n";
        file_put_contents(__DIR__ . '/config/database.php', $cfg);
        file_put_contents(__DIR__ . '/storage/installed.lock', date('c'));

        header('Location: install.php?step=done');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $step = 'form';
    }
}

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install — Chiggah Manalone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#16141a; --paper:#f4efe4; --copper:#c46a2b; --mint:#1f8a78; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:Outfit,sans-serif; background:#1b1714; color:var(--ink); min-height:100vh; display:grid; place-items:center; padding:24px; }
        .card { width:min(560px,100%); background:var(--paper); border-radius:20px; padding:36px; box-shadow:0 30px 80px rgba(0,0,0,.35); }
        h1 { font-family:Fraunces,serif; margin:0 0 6px; font-size:1.7rem; }
        p.lead { color:#5c564c; margin:0 0 24px; }
        label { display:block; font-size:.8rem; font-weight:600; margin:12px 0 6px; }
        input { width:100%; padding:12px 14px; border:1px solid #d5cbb8; border-radius:10px; font:inherit; background:#fffdf8; }
        .row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        button { margin-top:20px; width:100%; background:var(--ink); color:#f4efe4; border:0; padding:14px; border-radius:12px; font:inherit; font-weight:600; cursor:pointer; }
        .err { background:#fde8e4; color:#8a2a1a; padding:10px 12px; border-radius:8px; margin-bottom:12px; font-size:.9rem; }
        .ok a { color:var(--mint); font-weight:600; }
        .hint { font-size:.8rem; color:#6b6458; margin-top:14px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Chiggah Manalone</h1>
    <?php if ($step === 'done'): ?>
        <p class="lead">Installation complete.</p>
        <div class="ok">
            <p>Open the <a href="<?= e(url()) ?>">public website</a> or <a href="<?= e(url('admin')) ?>">admin dashboard</a>.</p>
            <p>Default staff password (unless you changed it): <strong>Admin@12345</strong></p>
            <p>Demo customer: <strong>customer@demo.com</strong> / <strong>password</strong></p>
        </div>
    <?php else: ?>
        <p class="lead">Create the MySQL database and seed demo data. XAMPP defaults are filled in.</p>
        <?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="install">
            <div class="row">
                <div><label>MySQL host</label><input name="host" value="127.0.0.1" required></div>
                <div><label>Port</label><input name="port" value="3306" required></div>
            </div>
            <label>Database name</label>
            <input name="name" value="chiggah_manalone" required>
            <div class="row">
                <div><label>Username</label><input name="user" value="root" required></div>
                <div><label>Password</label><input name="pass" type="password" value=""></div>
            </div>
            <label>Admin email</label>
            <input name="admin_email" type="email" value="admin@chiggahmanalone.co.tz" required>
            <label>Admin password</label>
            <input name="admin_pass" type="password" value="Admin@12345" required>
            <button type="submit">Install system</button>
            <p class="hint">Demo accounts use password <code>password</code> except the admin account you set here. Seed data includes products, repairs, projects, CCTV and a paid invoice.</p>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
