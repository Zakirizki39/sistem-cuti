-- =====================================================
-- Database: Sistem Manajemen Cuti Karyawan
-- Import lewat phpMyAdmin atau: mysql -u root -p < db_cuti.sql
-- =====================================================
CREATE DATABASE IF NOT EXISTS db_cuti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_cuti;

DROP TABLE IF EXISTS pengajuan_cuti;
DROP TABLE IF EXISTS saldo_cuti;
DROP TABLE IF EXISTS jenis_cuti;
DROP TABLE IF EXISTS karyawan;
DROP TABLE IF EXISTS departemen;

-- 1. Departemen
CREATE TABLE departemen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_departemen VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 2. Karyawan (sekaligus akun login; role menentukan hak akses)
CREATE TABLE karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,              -- simpan hasil password_hash()
    role ENUM('karyawan','atasan','hrd') NOT NULL DEFAULT 'karyawan',
    departemen_id INT NULL,
    atasan_id INT NULL,                          -- atasan langsung (relasi ke tabel ini sendiri)
    tanggal_masuk DATE NOT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (departemen_id) REFERENCES departemen(id) ON DELETE SET NULL,
    FOREIGN KEY (atasan_id) REFERENCES karyawan(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3. Jenis cuti
CREATE TABLE jenis_cuti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_cuti VARCHAR(50) NOT NULL UNIQUE,
    jatah_hari INT NOT NULL,                     -- jatah per tahun
    keterangan VARCHAR(255) NULL
) ENGINE=InnoDB;

-- 4. Saldo cuti per karyawan per jenis per tahun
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

-- 5. Pengajuan cuti (alur: atasan -> HRD)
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

-- =====================================================
-- DATA DUMMY
-- Semua akun password-nya: "password"  (hash bcrypt standar)
-- =====================================================
INSERT INTO departemen (nama_departemen) VALUES
('IT'), ('Keuangan'), ('Pemasaran'), ('SDM');

INSERT INTO jenis_cuti (nama_cuti, jatah_hari, keterangan) VALUES
('Cuti Tahunan', 12, 'Cuti tahunan reguler'),
('Cuti Sakit', 14, 'Wajib melampirkan keterangan sakit'),
('Cuti Melahirkan', 90, 'Untuk karyawati'),
('Cuti Penting', 5, 'Keperluan keluarga mendesak');

INSERT INTO karyawan (nip, nama, email, password, role, departemen_id, atasan_id, tanggal_masuk) VALUES
('HRD001', 'Rina Hartati', 'hrd@perusahaan.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hrd', 4, NULL, '2020-01-10'),
('MGR001', 'Budi Santoso', 'leader@perusahaan.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'atasan', 1, NULL, '2019-03-01'),
('KRY001', 'Zaki Rizki Romadhon', 'zaki@perusahaan.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'karyawan', 2, 2, '2022-06-15');

-- Saldo cuti tahun berjalan untuk semua karyawan x semua jenis cuti
INSERT INTO saldo_cuti (karyawan_id, jenis_cuti_id, tahun, jatah)
SELECT k.id, j.id, YEAR(CURDATE()), j.jatah_hari
FROM karyawan k CROSS JOIN jenis_cuti j;

INSERT INTO pengajuan_cuti
(karyawan_id, jenis_cuti_id, tanggal_mulai, tanggal_selesai, jumlah_hari, alasan, status, atasan_id)
VALUES
(3, 1, '2026-12-22', '2026-12-24', 3, 'Liburan akhir tahun bersama keluarga', 'menunggu_atasan', 2);