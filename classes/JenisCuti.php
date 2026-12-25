<?php

class JenisCuti extends Model
{
    protected string $table = 'jenis_cuti';

    public function create(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO jenis_cuti (nama_cuti, jatah_hari, keterangan)
             VALUES (:nama, :jatah, :ket)"
        );
        $ok = $stmt->execute([
            ':nama'  => trim($data['nama_cuti']),
            ':jatah' => (int) $data['jatah_hari'],
            ':ket'   => trim($data['keterangan'] ?? ''),
        ]);

        // Jenis cuti baru -> buatkan saldo untuk semua karyawan tahun ini
        if ($ok) {
            $id = (int) $this->conn->lastInsertId();
            (new SaldoCuti())->inisialisasiJenisCuti($id, (int) date('Y'));
        }
        return $ok;
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE jenis_cuti
             SET nama_cuti = :nama, jatah_hari = :jatah, keterangan = :ket
             WHERE id = :id"
        );
        return $stmt->execute([
            ':nama'  => trim($data['nama_cuti']),
            ':jatah' => (int) $data['jatah_hari'],
            ':ket'   => trim($data['keterangan'] ?? ''),
            ':id'    => $id,
        ]);
    }

    /** Jenis cuti tidak boleh dihapus jika sudah pernah dipakai pengajuan. */
    public function sudahDipakai(int $id): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM pengajuan_cuti WHERE jenis_cuti_id = :id"
        );
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
