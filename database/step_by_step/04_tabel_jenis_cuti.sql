-- LANGKAH 4: tabel jenis_cuti
USE db_cuti;
CREATE TABLE jenis_cuti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_cuti VARCHAR(50) NOT NULL UNIQUE,
    jatah_hari INT NOT NULL,
    keterangan VARCHAR(255) NULL
) ENGINE=InnoDB;
