-- LANGKAH 11 (opsional): contoh satu pengajuan dari Andi untuk uji coba approval
-- Ubah tanggalnya jika sudah lewat; tanggal mulai tidak boleh di masa lalu saat mengajukan lewat aplikasi.
USE db_cuti;
INSERT INTO pengajuan_cuti
(karyawan_id, jenis_cuti_id, tanggal_mulai, tanggal_selesai, jumlah_hari, alasan, status, atasan_id)
VALUES
(3, 1, '2026-12-22', '2026-12-24', 3, 'Liburan akhir tahun bersama keluarga', 'menunggu_atasan', 2);
