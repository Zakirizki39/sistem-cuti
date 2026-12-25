-- LANGKAH 3: tabel karyawan (sekaligus akun login)
-- Butuh tabel departemen (langkah 2). atasan_id mengarah ke tabel ini sendiri.
USE db_cuti;
CREATE TABLE karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('karyawan','atasan','hrd') NOT NULL DEFAULT 'karyawan',
    departemen_id INT NULL,
    atasan_id INT NULL,
    tanggal_masuk DATE NOT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (departemen_id) REFERENCES departemen(id) ON DELETE SET NULL,
    FOREIGN KEY (atasan_id) REFERENCES karyawan(id) ON DELETE SET NULL
) ENGINE=InnoDB;
