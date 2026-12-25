-- LANGKAH 9: akun dummy. Password semua akun: "password"
-- Urutan insert penting: HRD (id 1) dan Budi (id 2) harus ada dulu
-- sebelum Andi dan Siti yang atasan_id-nya = 2.
USE db_cuti;
INSERT INTO karyawan (nip, nama, email, password, role, departemen_id, atasan_id, tanggal_masuk) VALUES
('HRD001', 'Rina Hartati', 'hrd@perusahaan.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hrd',      4, NULL, '2020-01-10'),
('MGR001', 'Budi Santoso', 'budi@perusahaan.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'atasan',   1, NULL, '2019-03-01'),
('KRY001', 'Andi Pratama', 'andi@perusahaan.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'karyawan', 1, 2,    '2022-06-15'),
('KRY002', 'Siti Aminah',  'siti@perusahaan.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'karyawan', 1, 2,    '2023-02-20');
