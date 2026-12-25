<?php
require_once __DIR__ . '/config/init.php';
Auth::cekRole(['hrd']);

$judul = 'Rekap Cuti Karyawan';
$model = new PengajuanCuti();

$tahun  = (int) ($_GET['tahun'] ?? date('Y'));
$status = $_GET['status'] ?? '';
$statusValid = ['menunggu_atasan', 'menunggu_hrd', 'disetujui', 'ditolak', 'dibatalkan'];
if ($status !== '' && !in_array($status, $statusValid, true)) {
    $status = '';
}

$daftar = $model->getRekap($tahun, $status);
$ringkas = $model->hitungPerStatus();
$totalHariDisetujui = 0;
foreach ($daftar as $p) {
    if ($p['status'] === 'disetujui') {
        $totalHariDisetujui += (int) $p['jumlah_hari'];
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="grid">
    <div class="stat"><div class="angka"><?= $ringkas['menunggu_atasan'] ?? 0 ?></div><div class="label">Menunggu Atasan</div></div>
    <div class="stat"><div class="angka"><?= $ringkas['menunggu_hrd'] ?? 0 ?></div><div class="label">Menunggu HRD</div></div>
    <div class="stat"><div class="angka"><?= $ringkas['disetujui'] ?? 0 ?></div><div class="label">Disetujui</div></div>
    <div class="stat"><div class="angka"><?= $ringkas['ditolak'] ?? 0 ?></div><div class="label">Ditolak</div></div>
</div>

<form method="get" class="card no-print">
    <div class="form-grid">
        <div class="row">
            <label for="tahun">Tahun (berdasarkan tanggal mulai)</label>
            <input type="number" id="tahun" name="tahun" min="2000" max="2100" value="<?= $tahun ?>">
        </div>
        <div class="row">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                <?php foreach ($statusValid as $s): ?>
                    <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= e(ucwords(str_replace('_', ' ', $s))) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <button class="btn">Tampilkan</button>
    <button type="button" class="btn btn-secondary" onclick="window.print()">Cetak</button>
</form>

<p>Menampilkan <strong><?= count($daftar) ?></strong> pengajuan tahun <?= $tahun ?>.
    Total hari cuti yang disetujui pada hasil ini: <strong><?= $totalHariDisetujui ?></strong> hari.</p>

<div class="table-wrap">
    <table>
        <tr>
            <th>No</th><th>Karyawan</th><th>Departemen</th><th>Jenis</th><th>Tanggal</th>
            <th>Hari</th><th>Status</th><th>Atasan</th><th>HRD</th>
        </tr>
        <?php foreach ($daftar as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($p['nama_karyawan']) ?><br><small class="muted"><?= e($p['nip']) ?></small></td>
                <td><?= e($p['nama_departemen'] ?? '-') ?></td>
                <td><?= e($p['nama_cuti']) ?></td>
                <td><?= formatTanggal($p['tanggal_mulai']) ?> s/d <?= formatTanggal($p['tanggal_selesai']) ?></td>
                <td><?= (int) $p['jumlah_hari'] ?></td>
                <td><?= labelStatus($p['status']) ?></td>
                <td><?= e($p['nama_atasan'] ?? '-') ?></td>
                <td><?= e($p['nama_hrd'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?>
            <tr><td colspan="9" class="empty">Tidak ada data untuk filter ini.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
