-- LANGKAH 5: tabel saldo_cuti
-- Butuh tabel karyawan (langkah 3) dan jenis_cuti (langkah 4).
USE db_cuti;
CREATE TABLE saldo_cuti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    jenis_cuti_id INT NOT NULL,
    tahun YEAR NOT NULL,
    jatah INT NOT NULL,
    terpakai INT NOT NULL DEFAULT 0,
    UNIQUE KEY uq_saldo (karyawan_id, jenis_cuti_id, tahun),
    FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE CASCADE,
    FOREIGN KEY (jenis_cuti_id) REFERENCES jenis_cuti(id) ON DELETE CASCADE
) ENGINE=InnoDB;
