# StoryFactory — Aplikasi Manajemen Penulisan Novel

**StoryFactory** adalah aplikasi web berbasis PHP Native dan MySQL untuk membantu penulis mengelola proyek novel, menyusun naskah per bab, memantau progres jumlah kata, serta mencatat detail karakter cerita (_Character Codex_).

## Fitur Utama

- **Autentikasi Penulis:** Registrasi akun baru dengan enkripsi kata sandi (`password_hash`) serta sistem _login_ dan _logout_ berbasis `$_SESSION`.
- **Manajemen Proyek Novel (CRUD):** Membuat, melihat daftar, mengedit sinopsis/target kata, dan menghapus proyek novel.
- **Editor Bab & Penghitung Kata Otomatis (CRUD):** Menulis, membaca/mengedit, dan menghapus bab naskah dengan kalkulasi jumlah kata serta _progress bar_ otomatis terhadap target novel.
- **Character Codex (CRUD):** Mengelola profil tokoh cerita lengkap dengan peran (_Protagonis, Antagonis, Pendukung, Mentor_), sifat, dan latar belakang (_backstory_).

## Teknologi yang Digunakan

- **Backend:** PHP Native (PDO Prepared Statements)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (Custom Properties & CSS Grid/Flexbox)

## Cara Instalasi Lokal (XAMPP)

1. Salin folder proyek ini ke dalam direktori `C:\xampp\htdocs\storyfactory`.
2. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buka **phpMyAdmin**, buat database baru bernama `storyfactory_db`, lalu impor file `storyfactory_db.sql`.
4. Sesuaikan konfigurasi koneksi pada file `koneksi.php` jika menggunakan _port_ atau _password_ MySQL yang berbeda.
5. Akses aplikasi melalui browser di `http://localhost/storyfactory/login.php`.
