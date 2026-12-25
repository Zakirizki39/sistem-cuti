-- LANGKAH 8: data awal jenis cuti
USE db_cuti;
INSERT INTO jenis_cuti (nama_cuti, jatah_hari, keterangan) VALUES
('Cuti Tahunan', 12, 'Cuti tahunan reguler'),
('Cuti Sakit', 14, 'Wajib melampirkan keterangan sakit'),
('Cuti Melahirkan', 90, 'Untuk karyawati'),
('Cuti Penting', 5, 'Keperluan keluarga mendesak');
