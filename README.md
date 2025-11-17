# Sistem Manajemen Kontak Sederhana  
Aplikasi web sederhana berbasis PHP yang berfungsi untuk mengelola data kontak.  
Sistem ini dibuat sebagai pemenuhan Tugas Akhir Modul Praktikum Pemrograman Web.

---

## Fitur Utama
- **Login System** (session-based)
- **Tambah Kontak** dengan validasi input
- **Edit Kontak**
- **Hapus Kontak**
- **Daftar Kontak** dalam tampilan tabel interaktif
- **Session Management**
- **Tampilan modern** (Bootstrap + custom CSS: gradient, shadow, hover effects)
- **Data disimpan di SESSION** (tanpa database sesuai ketentuan modul)

---

## Teknologi yang Digunakan
- **PHP 7+ / 8+**
- **HTML5**
- **CSS3**
- **Bootstrap 5.3**
- **Session PHP**

---

## Struktur Folder
```
/project-folder/
│ index.php
│ tambah.php
│ edit.php
│ delete.php
│ login.php
│ logout.php
│ style.css
│ README.md
```

---

## Cara Menjalankan di Lokal
1. Pastikan sudah menginstall:
   - XAMPP / Laragon / Apache + PHP
2. Salin project ke folder:
   ```
   htdocs/ (XAMPP)
   www/ (Laragon)
   ```
3. Jalankan Apache pada control panel.
4. Akses di browser:
   ```
   http://localhost/nama-folder-kamu/
   ```
5. Login menggunakan credential:
   - **Username:** admin  
   - **Password:** 123456

---

## Alur Sistem Singkat
1. User login untuk mengakses sistem.
2. Setelah login, user diarahkan ke halaman **Daftar Kontak**.
3. User dapat:
   - Menambah kontak baru
   - Mengedit kontak yang sudah ada
   - Menghapus kontak
4. Semua data tersimpan sementara pada **session PHP**.
5. User dapat logout untuk mengakhiri session.

---

## Tampilan & Desain
Aplikasi ini menggunakan:
- Gradient background
- Glassmorphism effect
- Smooth hover animations
- Card rounded & shadow
- Warna yang konsisten dan profesional  

Seluruh style disatukan dalam satu file: **style.css**

---

## Author
Dara Ayu Rahmadilla  
Tugas Akhir Praktikum Pemrograman Web  
Universitas Lampung

---

## Catatan
Sistem ini **tidak menggunakan database** karena mengikuti ketentuan modul praktikum yang mewajibkan penggunaan **session** sebagai media penyimpanan data.

Jika ingin mengembangkan versi database (MySQL), fitur tersebut dapat ditambahkan dengan mudah.

---

Terima kasih 🙌  
Semoga sistem ini bermanfaat untuk proses pembelajaran dan pengembangan proyek selanjutnya.
