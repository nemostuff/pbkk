<?php

declare(strict_types=1);

$writableBase = '/tmp/hocha-writable';
foreach (['cache', 'debugbar', 'logs', 'session', 'uploads'] as $dir) {
    $path = $writableBase . '/' . $dir;
    if (!is_dir($path)) {
        mkdir($path, 0775, true);
    }
}

if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__) . '/public/index.php';

require dirname(__DIR__) . '/public/index.php';
