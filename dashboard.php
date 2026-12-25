<?php
require_once __DIR__ . '/config/init.php';
Auth::wajibLogin();

$judul = 'Dashboard';
$userId = Auth::id();
$role = Auth::role();
$tahun = (int) date('Y');

(new SaldoCuti())->inisialisasiKaryawan($userId, $tahun);
$saldoList = (new SaldoCuti())->getByKaryawan($userId, $tahun);
$pengajuan = new PengajuanCuti();
$terakhir = array_slice($pengajuan->getByKaryawan($userId), 0, 5);

$menungguSaya = 0;
if ($role === 'atasan') {
    $menungguSaya = count($pengajuan->getMenungguAtasan($userId));
} elseif ($role === 'hrd') {
    $menungguSaya = count($pengajuan->getMenungguHRD());
}

require __DIR__ . '/includes/header.php';
?>

<p>Selamat datang, <strong><?= e(Auth::user()['nama']) ?></strong>.</p>

<?php if (in_array($role, ['atasan', 'hrd'], true)): ?>
    <div class="alert alert-info">
        Ada <strong><?= $menungguSaya ?></strong> pengajuan menunggu persetujuan Anda.
        <a href="approval.php">Lihat sekarang</a>
    </div>
<?php endif; ?>

<h2>Saldo Cuti Tahun <?= $tahun ?></h2>
<div class="grid">
    <?php foreach ($saldoList as $s): ?>
        <div class="stat">
            <div class="angka"><?= (int) $s['sisa'] ?> <small class="muted">/ <?= (int) $s['jatah'] ?></small></div>
            <div class="label"><?= e($s['nama_cuti']) ?> (sisa hari)</div>
        </div>
    <?php endforeach; ?>
    <?php if (!$saldoList): ?>
        <div class="card empty">Belum ada data saldo cuti untuk tahun ini.</div>
    <?php endif; ?>
</div>

<div class="toolbar">
    <h2 style="margin:0">Pengajuan Terakhir</h2>
    <a href="ajukan_cuti.php" class="btn">+ Ajukan Cuti</a>
</div>
<div class="table-wrap">
    <table>
        <tr><th>Jenis</th><th>Tanggal</th><th>Hari</th><th>Status</th></tr>
        <?php foreach ($terakhir as $p): ?>
            <tr>
                <td><?= e($p['nama_cuti']) ?></td>
                <td><?= formatTanggal($p['tanggal_mulai']) ?> s/d <?= formatTanggal($p['tanggal_selesai']) ?></td>
                <td><?= (int) $p['jumlah_hari'] ?></td>
                <td><?= labelStatus($p['status']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$terakhir): ?>
            <tr><td colspan="4" class="empty">Belum ada pengajuan cuti.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
