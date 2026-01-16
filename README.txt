MANAGEMENT SISWA (PHP Native)

Cara Install (XAMPP/Laragon):
1) Buat folder: htdocs/manajemen_siswa
2) Copy semua file dari zip ini ke folder tersebut.
3) Buat database:
   - Buka phpMyAdmin
   - Import file: db_manajemen_siswa.sql
4) Atur koneksi DB:
   - Edit: config/config.php (host, user, pass, db)
5) Jalankan:
   - http://localhost/manajemen_siswa/auth/login.php

Akun default:
- username: admin
- password: admin123

Catatan:
- Password menggunakan password_hash() & password_verify() (aman, tidak error hash).
- Folder uploads/ untuk foto siswa & bukti izin.
