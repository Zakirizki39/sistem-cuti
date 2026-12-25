# Menjalankan database step by step (Laragon / HeidiSQL)

Jalankan file SESUAI URUTAN nomor. Setelah tiap langkah, cek hasilnya.

| No | File | Cek hasilnya |
|----|------|--------------|
| 1 | 01_buat_database.sql | Database `db_cuti` muncul di daftar database |
| 2 | 02_tabel_departemen.sql | Tabel `departemen` muncul |
| 3 | 03_tabel_karyawan.sql | Tabel `karyawan` muncul |
| 4 | 04_tabel_jenis_cuti.sql | Tabel `jenis_cuti` muncul |
| 5 | 05_tabel_saldo_cuti.sql | Tabel `saldo_cuti` muncul |
| 6 | 06_tabel_pengajuan_cuti.sql | Tabel `pengajuan_cuti` muncul |
| 7 | 07_data_departemen.sql | `SELECT * FROM departemen;` -> 4 baris |
| 8 | 08_data_jenis_cuti.sql | `SELECT * FROM jenis_cuti;` -> 4 baris |
| 9 | 09_data_karyawan.sql | `SELECT * FROM karyawan;` -> 4 baris |
| 10 | 10_data_saldo_cuti.sql | `SELECT * FROM saldo_cuti;` -> 16 baris |
| 11 | 11_data_pengajuan_cuti.sql | `SELECT * FROM pengajuan_cuti;` -> 1 baris (opsional) |

`00_reset_opsional.sql` menghapus semua tabel kalau mau mengulang dari awal.

Cara di HeidiSQL: File -> Load SQL file -> pilih file -> tekan F9.
Langkah 1 dijalankan tanpa memilih database dulu; langkah 2 dst. sudah memuat `USE db_cuti;`.

Catatan: tabel harus dibuat berurutan karena ada foreign key
(departemen -> karyawan -> jenis_cuti -> saldo_cuti -> pengajuan_cuti).
