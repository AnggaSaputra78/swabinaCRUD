# CRUD Karyawan - PT Swabina Gatra Tuban

Aplikasi CRUD sederhana namun modern untuk portofolio magang.
Teknologi: PHP + MySQL (mysqli), HTML + CSS + JS (tanpa framework besar).

## Struktur Folder
.
├── db.php
├── functions.php
├── index.php
├── add.php
├── edit.php
├── delete.php
├── swabina.sql
├── README.md
└── assets
    ├── css
    │   └── style.css
    └── js
        └── app.js

## Cara Menjalankan (Laragon/XAMPP)
1. **Clone/Copy** folder `swabina_crud` ke direktori web server Anda:
   - Laragon: `C:\laragon\www\swabina_crud`
   - XAMPP: `C:\xampp\htdocs\swabina_crud`
2. **Buat Database**:
   - Buka **phpMyAdmin** → jalankan file `swabina.sql` (import atau paste ke tab SQL).
3. **Konfigurasi Koneksi**:
   - Edit `db.php` jika perlu (host/user/pass/db). Default Laragon: user `root`, password kosong.
4. **Jalankan Aplikasi**:
   - Akses di browser: `http://localhost/swabina_crud`.
5. **Fitur**:
   - Tambah/Edit/Hapus via modal pop-up.
   - Pencarian real-time, sorting kolom, pagination.
   - Validasi form (frontend & backend).
   - Notifikasi sukses/gagal dengan alert warna.
6. **Catatan**:
   - Aplikasi ini memuat semua data ke klien untuk keperluan pencarian/sorting/pagination via JavaScript. Untuk data besar, pertimbangkan server-side pagination.

## Keamanan & Peningkatan (opsional)
- Tambahkan CSRF token & autentikasi login sederhana.
- Gunakan server-side pagination untuk data besar.
- Terapkan role-based access control bila diperlukan.
