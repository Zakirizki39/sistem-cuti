-- LANGKAH 6: tabel pengajuan_cuti (alur persetujuan atasan -> HRD)
-- Butuh tabel karyawan dan jenis_cuti.
USE db_cuti;
CREATE TABLE pengajuan_cuti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    jenis_cuti_id INT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    jumlah_hari INT NOT NULL,
    alasan TEXT NOT NULL,
    status ENUM('menunggu_atasan','menunggu_hrd','disetujui','ditolak','dibatalkan')
        NOT NULL DEFAULT 'menunggu_atasan',
    atasan_id INT NULL,
    catatan_atasan VARCHAR(255) NULL,
    tgl_keputusan_atasan DATETIME NULL,
    hrd_id INT NULL,
    catatan_hrd VARCHAR(255) NULL,
    tgl_keputusan_hrd DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE CASCADE,
    FOREIGN KEY (jenis_cuti_id) REFERENCES jenis_cuti(id),
    FOREIGN KEY (atasan_id) REFERENCES karyawan(id) ON DELETE SET NULL,
    FOREIGN KEY (hrd_id) REFERENCES karyawan(id) ON DELETE SET NULL
) ENGINE=InnoDB;
