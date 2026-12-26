# Sistem Manajemen Cuti Karyawan

PHP native (tanpa framework), OOP, MySQL (PDO).

## Cara menjalankan (XAMPP)
1. Salin folder `FP_sistem_cuti` ke `C:\xampp\htdocs\`.
2. Nyalakan Apache dan MySQL di XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin lalu Import file `database/db_cuti.sql`.
4. Salin `config/config.example.php` menjadi `config/config.local.php`, lalu isi user/password MySQL.
5. Buka http://localhost/FP_sistem_cuti/

## Cara menjalankan (Laragon)
1. Salin folder `FP_sistem_cuti` ke `C:\laragon\www\`.
2. Buka Laragon, klik **Start All**.
3. Buka phpMyAdmin lalu Import file `database/db_cuti.sql`.
4. Salin `config/config.example.php` menjadi `config/config.local.php`, lalu isi user/password MySQL.
5. Buka http://localhost/FP_sistem_cuti/

## Akun dummy (password semua: `password`)
| Role | Email | Password |
|---|---|---|
| HRD | hrd@perusahaan.com | password |
| Atasan | leader@perusahaan.com | password |
| Karyawan | zaki@perusahaan.com | password |

## Struktur
```
config/     konfigurasi dan init (session, autoload)
classes/    Database, Model (abstract), Karyawan, Departemen, JenisCuti,
            SaldoCuti, PengajuanCuti, Auth
includes/   helpers, header, footer
assets/     style.css
database/   db_cuti.sql
*.php       halaman (login, dashboard, ajukan_cuti, riwayat_cuti, approval,
            karyawan, departemen, jenis_cuti, rekap)
```

## Alur status
menunggu_atasan -> menunggu_hrd -> disetujui (saldo berkurang).
Bisa ditolak di tiap tahap atau dibatalkan pemohon. Karyawan tanpa atasan langsung ke HRD.
