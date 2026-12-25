<?php
require_once __DIR__ . '/config/init.php';
Auth::cekRole(['hrd']);

$judul = 'Data Jenis Cuti';
$model = new JenisCuti();
$aksi = $_GET['aksi'] ?? 'list';
$error = '';

// ---------- Proses POST (tambah / ubah / hapus) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if (($_POST['aksi'] ?? '') === 'hapus') {
            if ($model->sudahDipakai($id)) {
                throw new Exception('Jenis cuti sudah dipakai pada pengajuan, tidak bisa dihapus.');
            }
            $model->delete($id);
            setFlash('success', 'Jenis cuti berhasil dihapus.');
            redirect('jenis_cuti.php');
        }

        $input = [
            'nama_cuti'  => trim($_POST['nama_cuti'] ?? ''),
            'jatah_hari' => (int) ($_POST['jatah_hari'] ?? 0),
            'keterangan' => trim($_POST['keterangan'] ?? ''),
        ];
        if ($input['nama_cuti'] === '' || $input['jatah_hari'] <= 0) {
            throw new Exception('Nama cuti dan jatah hari (lebih dari 0) wajib diisi.');
        }

        if ($id > 0) {
            $model->update($id, $input);
            setFlash('success', 'Jenis cuti berhasil diperbarui.');
        } else {
            $model->create($input);
            setFlash('success', 'Jenis cuti berhasil ditambahkan.');
        }
        redirect('jenis_cuti.php');
    } catch (PDOException $e) {
        $error = ($e->getCode() == 23000) ? 'Nama jenis cuti sudah ada.' : 'Terjadi kesalahan database.';
        $aksi = $id > 0 ? 'edit' : 'tambah';
        $_GET['id'] = $id;
    } catch (Exception $e) {
        $error = $e->getMessage();
        $aksi = ($id > 0 && ($_POST['aksi'] ?? '') !== 'hapus') ? 'edit' : (($_POST['aksi'] ?? '') === 'hapus' ? 'list' : 'tambah');
        $_GET['id'] = $id;
    }
}

$data = ['id' => 0, 'nama_cuti' => '', 'jatah_hari' => 12, 'keterangan' => ''];
if ($aksi === 'edit') {
    $row = $model->getById((int) ($_GET['id'] ?? 0));
    if (!$row) {
        redirect('jenis_cuti.php');
    }
    $data = $row;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $aksi !== 'list') {
    $data = array_merge($data, [
        'nama_cuti'  => $_POST['nama_cuti'] ?? $data['nama_cuti'],
        'jatah_hari' => $_POST['jatah_hari'] ?? $data['jatah_hari'],
        'keterangan' => $_POST['keterangan'] ?? $data['keterangan'],
    ]);
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<?php if ($aksi === 'tambah' || $aksi === 'edit'): ?>
    <div class="card">
        <h2 style="margin-top:0"><?= $aksi === 'edit' ? 'Ubah' : 'Tambah' ?> Jenis Cuti</h2>
        <form method="post">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
            <div class="form-grid">
                <div class="row">
                    <label for="nama_cuti">Nama Cuti</label>
                    <input type="text" id="nama_cuti" name="nama_cuti" required maxlength="50" value="<?= e($data['nama_cuti']) ?>">
                </div>
                <div class="row">
                    <label for="jatah_hari">Jatah per Tahun (hari)</label>
                    <input type="number" id="jatah_hari" name="jatah_hari" required min="1" value="<?= e($data['jatah_hari']) ?>">
                    <div class="hint">Perubahan jatah hanya berlaku untuk saldo baru, bukan saldo yang sudah ada.</div>
                </div>
            </div>
            <div class="row">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan" maxlength="255" value="<?= e($data['keterangan']) ?>">
            </div>
            <button class="btn">Simpan</button>
            <a href="jenis_cuti.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
<?php else: ?>
    <div class="toolbar">
        <span class="muted">Kelola jenis cuti dan jatah tahunannya</span>
        <a href="jenis_cuti.php?aksi=tambah" class="btn">+ Tambah Jenis Cuti</a>
    </div>
    <div class="table-wrap">
        <table>
            <tr><th>No</th><th>Nama Cuti</th><th>Jatah (hari/tahun)</th><th>Keterangan</th><th>Aksi</th></tr>
            <?php foreach ($model->getAll() as $i => $j): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($j['nama_cuti']) ?></td>
                    <td><?= (int) $j['jatah_hari'] ?></td>
                    <td><?= e($j['keterangan']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-small" href="jenis_cuti.php?aksi=edit&id=<?= (int) $j['id'] ?>">Ubah</a>
                        <form method="post" onsubmit="return confirm('Hapus jenis cuti ini?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= (int) $j['id'] ?>">
                            <button class="btn btn-small btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
