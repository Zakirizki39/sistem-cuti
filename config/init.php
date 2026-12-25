<?php
// File ini di-include di setiap halaman: session, config, autoload class, helper.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Production: error dicatat di log, tidak ditampilkan ke pengguna
ini_set('display_errors', '0');
ini_set('log_errors', '1');

date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../includes/helpers.php';

// Autoload: nama class = nama file di folder /classes
spl_autoload_register(function (string $class) {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
