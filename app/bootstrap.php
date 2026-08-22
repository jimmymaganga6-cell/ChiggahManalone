<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', ROOT . '/app');
define('CONFIG', ROOT . '/config');
define('PUBLIC_PATH', ROOT . '/public');

$config = require CONFIG . '/app.php';
date_default_timezone_set($config['timezone']);

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$basePath = rtrim($scriptDir === '/' ? '' : $scriptDir, '/');
if ($basePath === '' || $basePath === '.') {
    $basePath = $config['base_path'] ?? '';
}
define('BASE_PATH', $basePath);
define('BASE_URL', BASE_PATH);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('cmts_session');
    session_start();
}

spl_autoload_register(function (string $class): void {
    $map = [
        APP . '/Core/' . $class . '.php',
        APP . '/Controllers/' . $class . '.php',
        APP . '/Controllers/Admin/' . $class . '.php',
        APP . '/Models/' . $class . '.php',
    ];
    foreach ($map as $file) {
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once APP . '/Core/Helpers.php';

$installedFlag = ROOT . '/storage/installed.lock';
$isInstall = (strpos($_SERVER['REQUEST_URI'] ?? '', '/install') !== false)
    || basename($_SERVER['SCRIPT_NAME'] ?? '') === 'install.php';

if (!is_file($installedFlag) && !$isInstall) {
    header('Location: ' . BASE_URL . '/install.php');
    exit;
}
