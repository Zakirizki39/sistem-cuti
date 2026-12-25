<?php
require_once __DIR__ . '/config/init.php';
Auth::cekRole(['atasan', 'hrd']);

$judul = 'Persetujuan Cuti';
$role = Auth::role();
$userId = Auth::id();
$model = new PengajuanCuti();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();
    $id      = (int) ($_POST['id'] ?? 0);
    $aksi    = $_POST['aksi'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');

    if ($aksi === 'tolak' && $catatan === '') {
        setFlash('error', 'Isi catatan alasan penolakan.');
    } elseif ($aksi === 'setuju') {
        $ok = ($role === 'hrd')
            ? $model->setujuiHRD($id, $userId, $catatan)
            : $model->setujuiAtasan($id, $userId, $catatan);
        setFlash($ok ? 'success' : 'error', $ok
            ? 'Pengajuan berhasil disetujui.'
            : 'Gagal memproses (status sudah berubah atau saldo tidak cukup).');
    } elseif ($aksi === 'tolak') {
        $ok = $model->tolak($id, $role, $userId, $catatan);
        setFlash($ok ? 'success' : 'error', $ok ? 'Pengajuan ditolak.' : 'Gagal memproses penolakan.');
    }
    redirect('approval.php');
}

$daftar = ($role === 'hrd') ? $model->getMenungguHRD() : $model->getMenungguAtasan($userId);

require __DIR__ . '/includes/header.php';
?>

<p class="muted">
    <?= $role === 'hrd'
        ? 'Pengajuan yang sudah disetujui atasan dan menunggu verifikasi akhir HRD.'
        : 'Pengajuan dari bawahan Anda yang menunggu keputusan.' ?>
</p>

<div class="table-wrap">
    <table>
        <tr>
            <th>Pemohon</th><th>Jenis</th><th>Tanggal</th><th>Hari</th><th>Alasan</th>
            <?php if ($role === 'hrd'): ?><th>Catatan Atasan</th><?php endif; ?>
            <th style="min-width:230px">Keputusan</th>
        </tr>
        <?php foreach ($daftar as $p): ?>
            <tr>
                <td><strong><?= e($p['nama_karyawan']) ?></strong><br><small class="muted"><?= e($p['nip']) ?> - <?= e($p['nama_departemen'] ?? '-') ?></small></td>
                <td><?= e($p['nama_cuti']) ?></td>
                <td><?= formatTanggal($p['tanggal_mulai']) ?> s/d <?= formatTanggal($p['tanggal_selesai']) ?></td>
                <td><?= (int) $p['jumlah_hari'] ?></td>
                <td><?= e($p['alasan']) ?></td>
                <?php if ($role === 'hrd'): ?><td><?= e($p['catatan_atasan'] ?? '-') ?></td><?php endif; ?>
                <td>
                    <form method="post">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <input type="text" name="catatan" placeholder="Catatan (wajib jika menolak)" style="margin-bottom:6px">
                        <div class="aksi">
                            <button name="aksi" value="setuju" class="btn btn-small btn-success">Setujui</button>
                            <button name="aksi" value="tolak" class="btn btn-small btn-danger">Tolak</button>
                        </div>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?>
            <tr><td colspan="7" class="empty">Tidak ada pengajuan yang menunggu.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
