<?php

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'aplikasi_cuti');
define('DB_USER', 'root');
define('DB_PASS', '');

if (php_sapi_name() === 'cli-server') {

    define('BASE_URL', '/');
} else {

    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/public/index.php';

    $scriptDir = dirname($scriptName);

    $basePath = rtrim($scriptDir, '/') . '/';

    if ($basePath === '/' || $basePath === '') {
        $basePath = '/public/';
    }

    define('BASE_URL', $basePath);
}

define('APP_NAME', 'Aplikasi Pengajuan Cuti'); 