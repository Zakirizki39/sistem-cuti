<?php
require_once __DIR__ . '/config/init.php';
Auth::wajibLogin();

$judul = 'Ajukan Cuti';
$userId = Auth::id();
$jenisList = (new JenisCuti())->getAll();
(new SaldoCuti())->inisialisasiKaryawan($userId, (int) date('Y'));
$saldoList = (new SaldoCuti())->getByKaryawan($userId, (int) date('Y'));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();
    try {
        (new PengajuanCuti())->create([
            'karyawan_id'     => $userId,
            'jenis_cuti_id'   => $_POST['jenis_cuti_id'] ?? 0,
            'tanggal_mulai'   => $_POST['tanggal_mulai'] ?? '',
            'tanggal_selesai' => $_POST['tanggal_selesai'] ?? '',
            'alasan'          => $_POST['alasan'] ?? '',
        ]);
        setFlash('success', 'Pengajuan cuti berhasil dikirim.');
        redirect('riwayat_cuti.php');
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<div class="card">
    <form method="post">
        <?= csrfField() ?>
        <div class="row">
            <label for="jenis_cuti_id">Jenis Cuti</label>
            <select name="jenis_cuti_id" id="jenis_cuti_id" required>
                <option value="">-- pilih --</option>
                <?php foreach ($jenisList as $j): ?>
                    <?php
                    $sisa = '';
                    foreach ($saldoList as $s) {
                        if ((int) $s['jenis_cuti_id'] === (int) $j['id']) {
                            $sisa = ' (sisa ' . (int) $s['sisa'] . ' hari)';
                        }
                    }
                    ?>
                    <option value="<?= (int) $j['id'] ?>" <?= ($_POST['jenis_cuti_id'] ?? '') == $j['id'] ? 'selected' : '' ?>>
                        <?= e($j['nama_cuti'] . $sisa) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-grid">
            <div class="row">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" min="<?= date('Y-m-d') ?>" required value="<?= e($_POST['tanggal_mulai'] ?? '') ?>">
            </div>
            <div class="row">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" min="<?= date('Y-m-d') ?>" required value="<?= e($_POST['tanggal_selesai'] ?? '') ?>">
            </div>
        </div>
        <div class="row">
            <label>Jumlah Hari</label>
            <strong id="jumlah_hari">-</strong>
            <div class="hint">Dihitung otomatis (hari kalender, termasuk tanggal mulai dan selesai).</div>
        </div>
        <div class="row">
            <label for="alasan">Alasan</label>
            <textarea id="alasan" name="alasan" rows="4" required><?= e($_POST['alasan'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn">Kirim Pengajuan</button>
        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
    // Hitung jumlah hari di sisi browser (hanya tampilan; validasi tetap di server)
    const mulai = document.getElementById('tanggal_mulai');
    const selesai = document.getElementById('tanggal_selesai');
    const out = document.getElementById('jumlah_hari');
    function hitung() {
        if (mulai.value && selesai.value) {
            const d = (new Date(selesai.value) - new Date(mulai.value)) / 86400000 + 1;
            out.textContent = d > 0 ? d + ' hari' : 'Tanggal tidak valid';
        } else {
            out.textContent = '-';
        }
    }
    mulai.addEventListener('change', () => { selesai.min = mulai.value; hitung(); });
    selesai.addEventListener('change', hitung);
    hitung();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
