<?php

class Karyawan extends Model
{
    protected string $table = 'karyawan';

    public function create(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO karyawan
             (nip, nama, email, password, role, departemen_id, atasan_id, tanggal_masuk, status)
             VALUES (:nip, :nama, :email, :password, :role, :dep, :atasan, :masuk, :status)"
        );
        $ok = $stmt->execute([
            ':nip'      => trim($data['nip']),
            ':nama'     => trim($data['nama']),
            ':email'    => trim($data['email']),
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':role'     => $data['role'],
            ':dep'      => $data['departemen_id'] !== '' ? $data['departemen_id'] : null,
            ':atasan'   => $data['atasan_id'] !== '' ? $data['atasan_id'] : null,
            ':masuk'    => $data['tanggal_masuk'],
            ':status'   => $data['status'] ?? 'aktif',
        ]);

        // Karyawan baru -> buatkan saldo cuti tahun ini
        if ($ok) {
            $id = (int) $this->conn->lastInsertId();
            (new SaldoCuti())->inisialisasiKaryawan($id, (int) date('Y'));
        }
        return $ok;
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE karyawan SET nip = :nip, nama = :nama, email = :email, role = :role,
                departemen_id = :dep, atasan_id = :atasan, tanggal_masuk = :masuk, status = :status";
        $params = [
            ':nip'    => trim($data['nip']),
            ':nama'   => trim($data['nama']),
            ':email'  => trim($data['email']),
            ':role'   => $data['role'],
            ':dep'    => $data['departemen_id'] !== '' ? $data['departemen_id'] : null,
            ':atasan' => $data['atasan_id'] !== '' ? $data['atasan_id'] : null,
            ':masuk'  => $data['tanggal_masuk'],
            ':status' => $data['status'],
            ':id'     => $id,
        ];

        // Password hanya diganti jika diisi
        if (!empty($data['password'])) {
            $sql .= ", password = :password";
            $params[':password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id = :id";
        return $this->conn->prepare($sql)->execute($params);
    }

    /** Verifikasi login. Mengembalikan data karyawan (tanpa password) atau null. */
    public function login(string $email, string $password): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM karyawan WHERE email = :email AND status = 'aktif'"
        );
        $stmt->execute([':email' => trim($email)]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        return null;
    }

    /** Semua karyawan lengkap dengan nama departemen dan nama atasan. */
    public function getAllDetail(): array
    {
        $sql = "SELECT k.*, d.nama_departemen, a.nama AS nama_atasan
                FROM karyawan k
                LEFT JOIN departemen d ON d.id = k.departemen_id
                LEFT JOIN karyawan a ON a.id = k.atasan_id
                ORDER BY k.id ASC";
        return $this->conn->query($sql)->fetchAll();
    }

    /** Daftar karyawan yang boleh jadi atasan (role atasan), tidak termasuk dirinya. */
    public function getCalonAtasan(int $kecualiId = 0): array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, role FROM karyawan
             WHERE role = 'atasan' AND status = 'aktif' AND id <> :id
             ORDER BY nama"
        );
        $stmt->execute([':id' => $kecualiId]);
        return $stmt->fetchAll();
    }

    public function getBawahan(int $atasanId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nip, nama FROM karyawan WHERE atasan_id = :id ORDER BY nama"
        );
        $stmt->execute([':id' => $atasanId]);
        return $stmt->fetchAll();
    }

    /** Cek apakah NIP / email sudah dipakai karyawan lain. */
    public function duplikat(string $nip, string $email, int $kecualiId = 0): ?string
    {
        $stmt = $this->conn->prepare(
            "SELECT nip, email FROM karyawan WHERE (nip = :nip OR email = :email) AND id <> :id LIMIT 1"
        );
        $stmt->execute([':nip' => trim($nip), ':email' => trim($email), ':id' => $kecualiId]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return $row['nip'] === trim($nip) ? 'NIP sudah digunakan.' : 'Email sudah digunakan.';
    }

    public function hitungPerRole(): array
    {
        $rows = $this->conn->query(
            "SELECT role, COUNT(*) AS jumlah FROM karyawan WHERE status = 'aktif' GROUP BY role"
        )->fetchAll();
        $hasil = ['karyawan' => 0, 'atasan' => 0, 'hrd' => 0];
        foreach ($rows as $r) {
            $hasil[$r['role']] = (int) $r['jumlah'];
        }
        return $hasil;
    }
}
