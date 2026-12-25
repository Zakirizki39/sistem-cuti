<?php

/**
 * Class PengajuanCuti
 * Inti sistem: pengajuan cuti dan alur persetujuan.
 *
 * Alur status:
 *   menunggu_atasan -> menunggu_hrd -> disetujui
 *   (tahap mana pun bisa -> ditolak, atau dibatalkan oleh pemohon)
 * Jika karyawan tidak punya atasan, pengajuan langsung ke menunggu_hrd.
 */
class PengajuanCuti extends Model
{
    protected string $table = 'pengajuan_cuti';
    private SaldoCuti $saldo;

    private const SELECT_DETAIL =
        "SELECT p.*, k.nip, k.nama AS nama_karyawan, d.nama_departemen,
                j.nama_cuti, ua.nama AS nama_atasan, uh.nama AS nama_hrd
         FROM pengajuan_cuti p
         JOIN karyawan k ON k.id = p.karyawan_id
         LEFT JOIN departemen d ON d.id = k.departemen_id
         JOIN jenis_cuti j ON j.id = p.jenis_cuti_id
         LEFT JOIN karyawan ua ON ua.id = p.atasan_id
         LEFT JOIN karyawan uh ON uh.id = p.hrd_id";

    public function __construct()
    {
        parent::__construct();
        $this->saldo = new SaldoCuti();
    }

    /** Hitung jumlah hari kalender (termasuk hari mulai dan hari selesai). */
    public function hitungHari(string $mulai, string $selesai): int
    {
        $a = new DateTime($mulai);
        $b = new DateTime($selesai);
        return (int) $a->diff($b)->days + 1;
    }

    /**
     * Membuat pengajuan baru. Melempar Exception berisi pesan jika validasi gagal.
     */
    public function create(array $data): bool
    {
        $karyawanId = (int) $data['karyawan_id'];
        $jenisId    = (int) $data['jenis_cuti_id'];
        $mulai      = $data['tanggal_mulai'];
        $selesai    = $data['tanggal_selesai'];
        $alasan     = trim($data['alasan'] ?? '');

        if ($jenisId <= 0 || !$mulai || !$selesai || $alasan === '') {
            throw new Exception('Semua kolom wajib diisi.');
        }
        if ($selesai < $mulai) {
            throw new Exception('Tanggal selesai tidak boleh sebelum tanggal mulai.');
        }
        if ($mulai < date('Y-m-d')) {
            throw new Exception('Tanggal mulai tidak boleh di masa lalu.');
        }
        if (substr($mulai, 0, 4) !== substr($selesai, 0, 4)) {
            throw new Exception('Cuti tidak boleh melewati pergantian tahun. Ajukan terpisah per tahun.');
        }

        $hari  = $this->hitungHari($mulai, $selesai);
        $tahun = (int) substr($mulai, 0, 4);

        // Pastikan saldo tahun tersebut sudah ada (mis. setelah ganti tahun)
        $this->saldo->inisialisasiKaryawan($karyawanId, $tahun);

        if ($this->saldo->getSaldo($karyawanId, $jenisId, $tahun) < $hari) {
            throw new Exception('Sisa saldo cuti tidak cukup untuk ' . $hari . ' hari.');
        }
        if ($this->adaTumpangTindih($karyawanId, $mulai, $selesai)) {
            throw new Exception('Tanggal bertabrakan dengan pengajuan cuti lain yang masih aktif.');
        }

        // Tentukan atasan; jika tidak ada langsung ke HRD
        $stmt = $this->conn->prepare("SELECT atasan_id FROM karyawan WHERE id = :id");
        $stmt->execute([':id' => $karyawanId]);
        $atasanId = $stmt->fetchColumn() ?: null;
        $status   = $atasanId ? 'menunggu_atasan' : 'menunggu_hrd';

        $stmt = $this->conn->prepare(
            "INSERT INTO pengajuan_cuti
             (karyawan_id, jenis_cuti_id, tanggal_mulai, tanggal_selesai, jumlah_hari, alasan, status, atasan_id)
             VALUES (:k, :j, :mulai, :selesai, :hari, :alasan, :status, :atasan)"
        );
        return $stmt->execute([
            ':k'       => $karyawanId,
            ':j'       => $jenisId,
            ':mulai'   => $mulai,
            ':selesai' => $selesai,
            ':hari'    => $hari,
            ':alasan'  => $alasan,
            ':status'  => $status,
            ':atasan'  => $atasanId,
        ]);
    }

    /** Hanya pengajuan yang masih menunggu yang boleh diedit oleh pemiliknya. */
    public function update(int $id, array $data): bool
    {
        $pengajuan = $this->getById($id);
        if (!$pengajuan || !in_array($pengajuan['status'], ['menunggu_atasan', 'menunggu_hrd'], true)) {
            return false;
        }
        $stmt = $this->conn->prepare("UPDATE pengajuan_cuti SET alasan = :alasan WHERE id = :id");
        return $stmt->execute([':alasan' => trim($data['alasan']), ':id' => $id]);
    }

    private function adaTumpangTindih(int $karyawanId, string $mulai, string $selesai): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM pengajuan_cuti
             WHERE karyawan_id = :k
               AND status IN ('menunggu_atasan','menunggu_hrd','disetujui')
               AND tanggal_mulai <= :selesai AND tanggal_selesai >= :mulai"
        );
        $stmt->execute([':k' => $karyawanId, ':mulai' => $mulai, ':selesai' => $selesai]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // ---------- Query ----------

    public function getDetail(int $id): ?array
    {
        $stmt = $this->conn->prepare(self::SELECT_DETAIL . " WHERE p.id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getByKaryawan(int $karyawanId): array
    {
        $stmt = $this->conn->prepare(
            self::SELECT_DETAIL . " WHERE p.karyawan_id = :k ORDER BY p.created_at DESC, p.id DESC"
        );
        $stmt->execute([':k' => $karyawanId]);
        return $stmt->fetchAll();
    }

    public function getMenungguAtasan(int $atasanId): array
    {
        $stmt = $this->conn->prepare(
            self::SELECT_DETAIL .
            " WHERE p.status = 'menunggu_atasan' AND p.atasan_id = :a ORDER BY p.created_at ASC"
        );
        $stmt->execute([':a' => $atasanId]);
        return $stmt->fetchAll();
    }

    public function getMenungguHRD(): array
    {
        return $this->conn->query(
            self::SELECT_DETAIL . " WHERE p.status = 'menunggu_hrd' ORDER BY p.created_at ASC"
        )->fetchAll();
    }

    /** Rekap untuk HRD dengan filter tahun dan status (opsional). */
    public function getRekap(int $tahun, string $status = ''): array
    {
        $sql    = self::SELECT_DETAIL . " WHERE YEAR(p.tanggal_mulai) = :tahun";
        $params = [':tahun' => $tahun];
        if ($status !== '') {
            $sql .= " AND p.status = :status";
            $params[':status'] = $status;
        }
        $sql .= " ORDER BY p.tanggal_mulai DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function hitungPerStatus(): array
    {
        $rows = $this->conn->query(
            "SELECT status, COUNT(*) AS jumlah FROM pengajuan_cuti GROUP BY status"
        )->fetchAll();
        $hasil = [];
        foreach ($rows as $r) {
            $hasil[$r['status']] = (int) $r['jumlah'];
        }
        return $hasil;
    }

    // ---------- Alur persetujuan ----------

    public function setujuiAtasan(int $id, int $atasanId, string $catatan = ''): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE pengajuan_cuti
             SET status = 'menunggu_hrd', catatan_atasan = :c, tgl_keputusan_atasan = NOW()
             WHERE id = :id AND status = 'menunggu_atasan' AND atasan_id = :a"
        );
        $stmt->execute([':c' => $catatan, ':id' => $id, ':a' => $atasanId]);
        return $stmt->rowCount() > 0;
    }

    /** Persetujuan akhir HRD. Saldo dikurangi dalam satu transaksi. */
    public function setujuiHRD(int $id, int $hrdId, string $catatan = ''): bool
    {
        $p = $this->getById($id);
        if (!$p || $p['status'] !== 'menunggu_hrd') {
            return false;
        }

        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare(
                "UPDATE pengajuan_cuti
                 SET status = 'disetujui', hrd_id = :h, catatan_hrd = :c, tgl_keputusan_hrd = NOW()
                 WHERE id = :id AND status = 'menunggu_hrd'"
            );
            $stmt->execute([':h' => $hrdId, ':c' => $catatan, ':id' => $id]);

            $tahun = (int) substr($p['tanggal_mulai'], 0, 4);
            $ok = $stmt->rowCount() > 0 && $this->saldo->kurangiSaldo(
                (int) $p['karyawan_id'],
                (int) $p['jenis_cuti_id'],
                $tahun,
                (int) $p['jumlah_hari']
            );

            if (!$ok) {
                $this->conn->rollBack();
                return false;
            }
            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    /** Penolakan oleh atasan (tahap 1) atau HRD (tahap 2). */
    public function tolak(int $id, string $role, int $userId, string $catatan = ''): bool
    {
        if ($role === 'atasan') {
            $stmt = $this->conn->prepare(
                "UPDATE pengajuan_cuti
                 SET status = 'ditolak', catatan_atasan = :c, tgl_keputusan_atasan = NOW()
                 WHERE id = :id AND status = 'menunggu_atasan' AND atasan_id = :u"
            );
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE pengajuan_cuti
                 SET status = 'ditolak', hrd_id = :u, catatan_hrd = :c, tgl_keputusan_hrd = NOW()
                 WHERE id = :id AND status = 'menunggu_hrd'"
            );
        }
        $stmt->execute([':c' => $catatan, ':id' => $id, ':u' => $userId]);
        return $stmt->rowCount() > 0;
    }

    /** Pemohon membatalkan pengajuannya selama belum diputuskan final. */
    public function batalkan(int $id, int $karyawanId): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE pengajuan_cuti SET status = 'dibatalkan'
             WHERE id = :id AND karyawan_id = :k
               AND status IN ('menunggu_atasan','menunggu_hrd')"
        );
        $stmt->execute([':id' => $id, ':k' => $karyawanId]);
        return $stmt->rowCount() > 0;
    }
}
