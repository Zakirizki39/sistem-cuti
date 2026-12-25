-- LANGKAH 2: tabel departemen (tidak punya foreign key)
USE db_cuti;
CREATE TABLE departemen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_departemen VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;
