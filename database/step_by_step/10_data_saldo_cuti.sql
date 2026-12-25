-- LANGKAH 10: saldo cuti tahun berjalan untuk semua karyawan x semua jenis cuti
USE db_cuti;
INSERT INTO saldo_cuti (karyawan_id, jenis_cuti_id, tahun, jatah)
SELECT k.id, j.id, YEAR(CURDATE()), j.jatah_hari
FROM karyawan k CROSS JOIN jenis_cuti j;
