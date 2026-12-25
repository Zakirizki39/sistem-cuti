<?php
require_once __DIR__ . '/config/init.php';
Auth::cekRole(['hrd']);

$judul = 'Data Departemen';
$model = new Departemen();
$aksi = $_GET['aksi'] ?? 'list';
$error = '';

// ---------- Proses POST (tambah / ubah / hapus) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if (($_POST['aksi'] ?? '') === 'hapus') {
            $model->delete($id);
            setFlash('success', 'Departemen berhasil dihapus.');
            redirect('departemen.php');
        }

        $nama = trim($_POST['nama_departemen'] ?? '');
        if ($nama === '') {
            throw new Exception('Nama departemen wajib diisi.');
        }

        if ($id > 0) {
            $model->update($id, ['nama_departemen' => $nama]);
            setFlash('success', 'Departemen berhasil diperbarui.');
        } else {
            $model->create(['nama_departemen' => $nama]);
            setFlash('success', 'Departemen berhasil ditambahkan.');
        }
        redirect('departemen.php');
    } catch (PDOException $e) {
        $error = ($e->getCode() == 23000) ? 'Nama departemen sudah ada.' : 'Terjadi kesalahan database.';
        $aksi = $id > 0 ? 'edit' : 'tambah';
        $_GET['id'] = $id;
    } catch (Exception $e) {
        $error = $e->getMessage();
        $aksi = $id > 0 ? 'edit' : 'tambah';
        $_GET['id'] = $id;
    }
}

$data = ['id' => 0, 'nama_departemen' => $_POST['nama_departemen'] ?? ''];
if ($aksi === 'edit') {
    $row = $model->getById((int) ($_GET['id'] ?? 0));
    if (!$row) {
        redirect('departemen.php');
    }
    $data = $_SERVER['REQUEST_METHOD'] === 'POST' ? array_merge($row, ['nama_departemen' => $_POST['nama_departemen'] ?? '']) : $row;
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<?php if ($aksi === 'tambah' || $aksi === 'edit'): ?>
    <div class="card">
        <h2 style="margin-top:0"><?= $aksi === 'edit' ? 'Ubah' : 'Tambah' ?> Departemen</h2>
        <form method="post">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
            <div class="row">
                <label for="nama_departemen">Nama Departemen</label>
                <input type="text" id="nama_departemen" name="nama_departemen" required maxlength="100" value="<?= e($data['nama_departemen']) ?>">
            </div>
            <button class="btn">Simpan</button>
            <a href="departemen.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
<?php else: ?>
    <div class="toolbar">
        <span class="muted">Kelola daftar departemen perusahaan</span>
        <a href="departemen.php?aksi=tambah" class="btn">+ Tambah Departemen</a>
    </div>
    <div class="table-wrap">
        <table>
            <tr><th>No</th><th>Nama Departemen</th><th>Aksi</th></tr>
            <?php foreach ($model->getAll() as $i => $d): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($d['nama_departemen']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-small" href="departemen.php?aksi=edit&id=<?= (int) $d['id'] ?>">Ubah</a>
                        <form method="post" onsubmit="return confirm('Hapus departemen ini?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                            <button class="btn btn-small btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
