<?php

class SaldoCuti extends Model
{
    protected string $table = 'saldo_cuti';

    public function create(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO saldo_cuti (karyawan_id, jenis_cuti_id, tahun, jatah, terpakai)
             VALUES (:k, :j, :t, :jatah, :terpakai)"
        );
        return $stmt->execute([
            ':k'        => $data['karyawan_id'],
            ':j'        => $data['jenis_cuti_id'],
            ':t'        => $data['tahun'],
            ':jatah'    => $data['jatah'],
            ':terpakai' => $data['terpakai'] ?? 0,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE saldo_cuti SET jatah = :jatah, terpakai = :terpakai WHERE id = :id"
        );
        return $stmt->execute([
            ':jatah'    => $data['jatah'],
            ':terpakai' => $data['terpakai'],
            ':id'       => $id,
        ]);
    }

    /** Sisa saldo (jatah - terpakai). Mengembalikan 0 jika baris saldo belum ada. */
    public function getSaldo(int $karyawanId, int $jenisCutiId, int $tahun): int
    {
        $stmt = $this->conn->prepare(
            "SELECT jatah - terpakai AS sisa FROM saldo_cuti
             WHERE karyawan_id = :k AND jenis_cuti_id = :j AND tahun = :t"
        );
        $stmt->execute([':k' => $karyawanId, ':j' => $jenisCutiId, ':t' => $tahun]);
        $row = $stmt->fetch();
        return $row ? (int) $row['sisa'] : 0;
    }

    /** Daftar saldo seorang karyawan pada satu tahun, lengkap dengan nama cuti. */
    public function getByKaryawan(int $karyawanId, int $tahun): array
    {
        $stmt = $this->conn->prepare(
            "SELECT s.*, j.nama_cuti, (s.jatah - s.terpakai) AS sisa
             FROM saldo_cuti s
             JOIN jenis_cuti j ON j.id = s.jenis_cuti_id
             WHERE s.karyawan_id = :k AND s.tahun = :t
             ORDER BY j.id"
        );
        $stmt->execute([':k' => $karyawanId, ':t' => $tahun]);
        return $stmt->fetchAll();
    }

    /** Menambah pemakaian saldo. Gagal (false) bila sisa saldo tidak cukup. */
    public function kurangiSaldo(int $karyawanId, int $jenisCutiId, int $tahun, int $hari): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE saldo_cuti SET terpakai = terpakai + :hari
             WHERE karyawan_id = :k AND jenis_cuti_id = :j AND tahun = :t
               AND (jatah - terpakai) >= :hari2"
        );
        $stmt->execute([
            ':hari'  => $hari,
            ':hari2' => $hari,
            ':k'     => $karyawanId,
            ':j'     => $jenisCutiId,
            ':t'     => $tahun,
        ]);
        return $stmt->rowCount() > 0;
    }

    /** Buat saldo semua jenis cuti untuk satu karyawan (dipanggil saat karyawan baru dibuat). */
    public function inisialisasiKaryawan(int $karyawanId, int $tahun): void
    {
        $stmt = $this->conn->prepare(
            "INSERT IGNORE INTO saldo_cuti (karyawan_id, jenis_cuti_id, tahun, jatah)
             SELECT :k, id, :t, jatah_hari FROM jenis_cuti"
        );
        $stmt->execute([':k' => $karyawanId, ':t' => $tahun]);
    }

    /** Buat saldo satu jenis cuti untuk semua karyawan (dipanggil saat jenis cuti baru dibuat). */
    public function inisialisasiJenisCuti(int $jenisCutiId, int $tahun): void
    {
        $stmt = $this->conn->prepare(
            "INSERT IGNORE INTO saldo_cuti (karyawan_id, jenis_cuti_id, tahun, jatah)
             SELECT k.id, j.id, :t, j.jatah_hari
             FROM karyawan k JOIN jenis_cuti j ON j.id = :j"
        );
        $stmt->execute([':t' => $tahun, ':j' => $jenisCutiId]);
    }
}
