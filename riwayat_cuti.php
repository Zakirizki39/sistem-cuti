<?php
require_once __DIR__ . '/config/init.php';
Auth::wajibLogin();

$judul = 'Riwayat Pengajuan Cuti';
$userId = Auth::id();
$model = new PengajuanCuti();

// Aksi batalkan (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'batalkan') {
    csrfVerify();
    if ($model->batalkan((int) $_POST['id'], $userId)) {
        setFlash('success', 'Pengajuan berhasil dibatalkan.');
    } else {
        setFlash('error', 'Pengajuan tidak dapat dibatalkan.');
    }
    redirect('riwayat_cuti.php');
}

$daftar = $model->getByKaryawan($userId);

require __DIR__ . '/includes/header.php';
?>

<div class="toolbar">
    <span class="muted">Semua pengajuan cuti milik Anda</span>
    <a href="ajukan_cuti.php" class="btn">+ Ajukan Cuti</a>
</div>

<div class="table-wrap">
    <table>
        <tr>
            <th>No</th><th>Jenis</th><th>Tanggal</th><th>Hari</th><th>Alasan</th>
            <th>Status</th><th>Catatan</th><th>Aksi</th>
        </tr>
        <?php foreach ($daftar as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($p['nama_cuti']) ?></td>
                <td><?= formatTanggal($p['tanggal_mulai']) ?> s/d <?= formatTanggal($p['tanggal_selesai']) ?></td>
                <td><?= (int) $p['jumlah_hari'] ?></td>
                <td><?= e($p['alasan']) ?></td>
                <td><?= labelStatus($p['status']) ?></td>
                <td>
                    <?php if ($p['catatan_atasan']): ?>
                        <div><small><strong>Atasan:</strong> <?= e($p['catatan_atasan']) ?></small></div>
                    <?php endif; ?>
                    <?php if ($p['catatan_hrd']): ?>
                        <div><small><strong>HRD:</strong> <?= e($p['catatan_hrd']) ?></small></div>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (in_array($p['status'], ['menunggu_atasan', 'menunggu_hrd'], true)): ?>
                        <form method="post" onsubmit="return confirm('Batalkan pengajuan ini?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="aksi" value="batalkan">
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button class="btn btn-small btn-danger">Batalkan</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?>
            <tr><td colspan="8" class="empty">Belum ada pengajuan cuti.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
