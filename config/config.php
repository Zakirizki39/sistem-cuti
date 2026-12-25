<?php
// Kredensial database ada di config.local.php (tidak ikut di-commit).
if (!file_exists(__DIR__ . '/config.local.php')) {
    exit('Konfigurasi belum ada. Salin config/config.example.php menjadi config/config.local.php.');
}
require_once __DIR__ . '/config.local.php';
define('APP_NAME', 'Sistem Manajemen Cuti');
