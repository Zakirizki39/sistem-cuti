    <?php
require_once __DIR__ . '/config/init.php';
Auth::cekRole(['hrd']);

$judul = 'Data Karyawan';
$model = new Karyawan();
$aksi = $_GET['aksi'] ?? 'list';
$error = '';

// ---------- Proses POST (tambah / ubah / hapus) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if (($_POST['aksi'] ?? '') === 'hapus') {
            if ($id === Auth::id()) {
                throw new Exception('Anda tidak dapat menghapus akun Anda sendiri.');
            }
            $model->delete($id);
            setFlash('success', 'Karyawan berhasil dihapus.');
            redirect('karyawan.php');
        }

        $input = [
            'nip'           => trim($_POST['nip'] ?? ''),
            'nama'          => trim($_POST['nama'] ?? ''),
            'email'         => trim($_POST['email'] ?? ''),
            'password'      => $_POST['password'] ?? '',
            'role'          => $_POST['role'] ?? 'karyawan',
            'departemen_id' => $_POST['departemen_id'] ?? '',
            'atasan_id'     => $_POST['atasan_id'] ?? '',
            'tanggal_masuk' => $_POST['tanggal_masuk'] ?? '',
            'status'        => $_POST['status'] ?? 'aktif',
        ];

        if ($input['nip'] === '' || $input['nama'] === '' || $input['email'] === '' || $input['tanggal_masuk'] === '') {
            throw new Exception('NIP, nama, email, dan tanggal masuk wajib diisi.');
        }
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Format email tidak valid.');
        }
        if (!in_array($input['role'], ['karyawan', 'atasan', 'hrd'], true)) {
            throw new Exception('Role tidak valid.');
        }
        if ($id === 0 && strlen($input['password']) < 6) {
            throw new Exception('Password minimal 6 karakter.');
        }
        if ($id > 0 && $input['password'] !== '' && strlen($input['password']) < 6) {
            throw new Exception('Password baru minimal 6 karakter.');
        }
        if ($id > 0 && $input['atasan_id'] !== '' && (int) $input['atasan_id'] === $id) {
            throw new Exception('Seseorang tidak boleh menjadi atasan bagi dirinya sendiri.');
        }
        if ($msg = $model->duplikat($input['nip'], $input['email'], $id)) {
            throw new Exception($msg);
        }

        if ($id > 0) {
            $model->update($id, $input);
            setFlash('success', 'Data karyawan berhasil diperbarui.');
        } else {
            $model->create($input);
            setFlash('success', 'Karyawan berhasil ditambahkan beserta saldo cutinya.');
        }
        redirect('karyawan.php');
    } catch (Exception $e) {
        $error = $e->getMessage();
        if (($_POST['aksi'] ?? '') === 'hapus') {
            $aksi = 'list';
        } else {
            $aksi = $id > 0 ? 'edit' : 'tambah';
            $_GET['id'] = $id;
        }
    }
}

$departemenList = (new Departemen())->getAll();

$data = [
    'id' => 0, 'nip' => '', 'nama' => '', 'email' => '', 'role' => 'karyawan',
    'departemen_id' => '', 'atasan_id' => '', 'tanggal_masuk' => date('Y-m-d'), 'status' => 'aktif',
];
if ($aksi === 'edit') {
    $row = $model->getById((int) ($_GET['id'] ?? 0));
    if (!$row) {
        redirect('karyawan.php');
    }
    $data = $row;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $aksi !== 'list') {
    foreach (['nip', 'nama', 'email', 'role', 'departemen_id', 'atasan_id', 'tanggal_masuk', 'status'] as $f) {
        if (isset($_POST[$f])) {
            $data[$f] = $_POST[$f];
        }
    }
}
$calonAtasan = $model->getCalonAtasan((int) $data['id']);

require __DIR__ . '/includes/header.php';
?>

<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<?php if ($aksi === 'tambah' || $aksi === 'edit'): ?>
    <div class="card">
        <h2 style="margin-top:0"><?= $aksi === 'edit' ? 'Ubah' : 'Tambah' ?> Karyawan</h2>
        <form method="post" autocomplete="off">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
            <div class="form-grid">
                <div class="row">
                    <label for="nip">NIP</label>
                    <input type="text" id="nip" name="nip" required maxlength="20" value="<?= e($data['nip']) ?>">
                </div>
                <div class="row">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required maxlength="100" value="<?= e($data['nama']) ?>">
                </div>
                <div class="row">
                    <label for="email">Email (untuk login)</label>
                    <input type="email" id="email" name="email" required maxlength="100" value="<?= e($data['email']) ?>">
                </div>
                <div class="row">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" <?= $aksi === 'tambah' ? 'required' : '' ?> minlength="6">
                    <?php if ($aksi === 'edit'): ?><div class="hint">Kosongkan jika tidak ingin mengganti password.</div><?php endif; ?>
                </div>
                <div class="row">
                    <label for="role">Role</label>
                    <select id="role" name="role">
                        <?php foreach (['karyawan' => 'Karyawan', 'atasan' => 'Atasan', 'hrd' => 'HRD'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= $data['role'] === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <label for="departemen_id">Departemen</label>
                    <select id="departemen_id" name="departemen_id">
                        <option value="">-- tidak ada --</option>
                        <?php foreach ($departemenList as $d): ?>
                            <option value="<?= (int) $d['id'] ?>" <?= (string) $data['departemen_id'] === (string) $d['id'] ? 'selected' : '' ?>>
                                <?= e($d['nama_departemen']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <label for="atasan_id">Atasan Langsung</label>
                    <select id="atasan_id" name="atasan_id">
                        <option value="">-- tidak ada (langsung ke HRD) --</option>
                        <?php foreach ($calonAtasan as $a): ?>
                            <option value="<?= (int) $a['id'] ?>" <?= (string) $data['atasan_id'] === (string) $a['id'] ? 'selected' : '' ?>>
                                <?= e($a['nama']) ?> (<?= e($a['role']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <label for="tanggal_masuk">Tanggal Masuk</label>
                    <input type="date" id="tanggal_masuk" name="tanggal_masuk" required value="<?= e($data['tanggal_masuk']) ?>">
                </div>
                <div class="row">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="aktif" <?= $data['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= $data['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>
            <button class="btn">Simpan</button>
            <a href="karyawan.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
<?php else: ?>
    <div class="toolbar">
        <span class="muted">Kelola data karyawan dan akun login</span>
        <a href="karyawan.php?aksi=tambah" class="btn">+ Tambah Karyawan</a>
    </div>
    <div class="table-wrap">
        <table>
            <tr>
                <th>No</th><th>NIP</th><th>Nama</th><th>Email</th><th>Role</th>
                <th>Departemen</th><th>Atasan</th><th>Status</th><th>Aksi</th>
            </tr>
            <?php foreach ($model->getAllDetail() as $i => $k): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($k['nip']) ?></td>
                    <td><?= e($k['nama']) ?></td>
                    <td><?= e($k['email']) ?></td>
                    <td><?= e(ucfirst($k['role'])) ?></td>
                    <td><?= e($k['nama_departemen'] ?? '-') ?></td>
                    <td><?= e($k['nama_atasan'] ?? '-') ?></td>
                    <td><span class="badge badge-<?= $k['status'] === 'aktif' ? 'success' : 'muted' ?>"><?= e(ucfirst($k['status'])) ?></span></td>
                    <td class="aksi">
                        <a class="btn btn-small" href="karyawan.php?aksi=edit&id=<?= (int) $k['id'] ?>">Ubah</a>
                        <?php if ((int) $k['id'] !== Auth::id()): ?>
                            <form method="post" onsubmit="return confirm('Hapus karyawan ini beserta seluruh data cutinya?')">
                                <?= csrfField() ?>
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                                <button class="btn btn-small btn-danger">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
