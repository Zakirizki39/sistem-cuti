<?php
// Layout atas: sidebar navigasi disesuaikan dengan role. Variabel $judul diisi oleh halaman.
$user    = Auth::user();
$role    = Auth::role();
$flash   = getFlash();
$halaman = basename($_SERVER['PHP_SELF']);

function menuAktif(string $file, string $halaman): string
{
    return $file === $halaman ? ' class="aktif"' : '';
}

// Ikon SVG sederhana (tanpa library eksternal)
function ikon(string $nama): string
{
    $path = [
        'home'     => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'plus'     => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>',
        'clock'    => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'check'    => '<polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
        'users'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'building' => '<rect x="4" y="2" width="16" height="20" rx="2"/><line x1="9" y1="22" x2="9" y2="18"/><line x1="15" y1="22" x2="15" y2="18"/><line x1="8" y1="6" x2="8" y2="6.01"/><line x1="12" y1="6" x2="12" y2="6.01"/><line x1="16" y1="6" x2="16" y2="6.01"/><line x1="8" y1="10" x2="8" y2="10.01"/><line x1="12" y1="10" x2="12" y2="10.01"/><line x1="16" y1="10" x2="16" y2="10.01"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'chart'    => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
    ];
    return '<svg class="ikon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($path[$nama] ?? '') . '</svg>';
}

$inisial = strtoupper(mb_substr($user['nama'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul ?? 'Halaman') ?> - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/style.css?v=2">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-logo"><?= ikon('calendar') ?></span>
            <span class="brand-text"><?= e(APP_NAME) ?></span>
        </div>

        <nav>
            <div class="nav-label">Menu utama</div>
            <a href="dashboard.php"<?= menuAktif('dashboard.php', $halaman) ?>><?= ikon('home') ?>Dashboard</a>
            <a href="ajukan_cuti.php"<?= menuAktif('ajukan_cuti.php', $halaman) ?>><?= ikon('plus') ?>Ajukan Cuti</a>
            <a href="riwayat_cuti.php"<?= menuAktif('riwayat_cuti.php', $halaman) ?>><?= ikon('clock') ?>Riwayat Saya</a>

            <?php if (in_array($role, ['atasan', 'hrd'], true)): ?>
                <div class="nav-label">Persetujuan</div>
                <a href="approval.php"<?= menuAktif('approval.php', $halaman) ?>><?= ikon('check') ?>Persetujuan Cuti</a>
            <?php endif; ?>

            <?php if ($role === 'hrd'): ?>
                <div class="nav-label">Kelola data</div>
                <a href="karyawan.php"<?= menuAktif('karyawan.php', $halaman) ?>><?= ikon('users') ?>Karyawan</a>
                <a href="departemen.php"<?= menuAktif('departemen.php', $halaman) ?>><?= ikon('building') ?>Departemen</a>
                <a href="jenis_cuti.php"<?= menuAktif('jenis_cuti.php', $halaman) ?>><?= ikon('calendar') ?>Jenis Cuti</a>
                <a href="rekap.php"<?= menuAktif('rekap.php', $halaman) ?>><?= ikon('chart') ?>Rekap Cuti</a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-user">
            <div class="avatar"><?= e($inisial) ?></div>
            <div class="info">
                <strong><?= e($user['nama']) ?></strong>
                <small><?= e(strtoupper($role)) ?></small>
            </div>
            <a href="logout.php" class="logout" title="Logout" aria-label="Logout"><?= ikon('logout') ?></a>
        </div>
    </aside>

    <div class="content">
        <main class="container">
            <h1><?= e($judul ?? '') ?></h1>
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>
