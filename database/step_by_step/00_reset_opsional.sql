-- OPSIONAL: hapus semua tabel jika ingin mengulang dari awal.
-- Urutan hapus dibalik karena ada foreign key.
USE db_cuti;
DROP TABLE IF EXISTS pengajuan_cuti;
DROP TABLE IF EXISTS saldo_cuti;
DROP TABLE IF EXISTS jenis_cuti;
DROP TABLE IF EXISTS karyawan;
DROP TABLE IF EXISTS departemen;
