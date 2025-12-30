# JABUTA - Sistem Pemesanan Hotel Danau Toba

## Deskripsi Proyek

JABUTA adalah sistem pemesanan hotel berbasis web yang dirancang khusus untuk memfasilitasi pemesanan akomodasi di sekitar Danau Toba, Sumatera Utara. Sistem ini menyediakan platform lengkap untuk pengguna biasa dan administrator untuk mengelola reservasi hotel dengan mudah dan efisien.

## Fitur Utama

### Untuk Pengguna:
- **Pencarian Hotel Real-time**: Cari hotel berdasarkan tanggal check-in/check-out, jumlah tamu, dan kriteria lainnya
- **Reservasi Mudah**: Proses pemesanan yang sederhana dengan konfirmasi instan
- **Manajemen Profil**: Kelola informasi pribadi dan riwayat pemesanan
- **Sistem Pembatalan**: Batalkan reservasi dengan mudah sesuai kebijakan hotel
- **Blog & Panduan Wisata**: Baca artikel dan panduan tentang destinasi wisata Danau Toba
- **Rating & Ulasan**: Lihat rating hotel dan fasilitas yang tersedia

### Untuk Administrator:
- **Dashboard Analytics**: Pantau statistik pengguna, hotel, dan reservasi secara real-time
- **Manajemen Hotel & Kamar**: Tambah, edit, dan hapus data hotel dan tipe kamar
- **Manajemen Reservasi**: Konfirmasi, batalkan, atau ubah status reservasi
- **Manajemen Pengguna**: Kelola akun pengguna dan level akses
- **Manajemen Blog**: Publikasikan artikel dan panduan wisata
- **Log Aktivitas**: Pantau semua aktivitas sistem secara real-time

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: Bootstrap 5.0
- **Icons**: Font Awesome 6.0
- **Web Server**: Apache/Nginx

## Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web server (Apache/Nginx)
- Composer (opsional, untuk dependency management)

## Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/criswando30/jabuta.git
   cd jabuta
   ```

2. **Konfigurasi Database**
   - Buat database baru di MySQL dengan nama `jabuta_hotel`
   - Import file SQL yang disediakan (lihat bagian Database Setup)

3. **Konfigurasi Web Server**
   - Pastikan folder project berada di dalam direktori web server (misalnya `htdocs` untuk XAMPP)
   - Konfigurasi virtual host jika diperlukan

4. **Konfigurasi Aplikasi**
   - Edit file `config/config.php` sesuai dengan pengaturan database Anda
   - Pastikan folder `assets/uploads/` memiliki permission write

5. **Akses Aplikasi**
   - Buka browser dan akses `http://localhost/jabuta`
   - Untuk admin panel: `http://localhost/jabuta/admin/dashboard.php`

## Setup Database

1. Buat database baru:
   ```sql
   CREATE DATABASE jabuta_hotel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Import struktur tabel dari file SQL yang disediakan atau buat tabel secara manual:

   **Tabel Users:**
   ```sql
   CREATE TABLE users (
       user_id INT PRIMARY KEY AUTO_INCREMENT,
       username VARCHAR(50) UNIQUE NOT NULL,
       email VARCHAR(100) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL,
       full_name VARCHAR(100),
       phone VARCHAR(20),
       user_level ENUM('user', 'admin', 'staff') DEFAULT 'user',
       is_active BOOLEAN DEFAULT TRUE,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
   );
   ```

   **Tabel Hotels:**
   ```sql
   CREATE TABLE hotels (
       hotel_id INT PRIMARY KEY AUTO_INCREMENT,
       hotel_name VARCHAR(100) NOT NULL,
       address TEXT,
       description TEXT,
       facilities TEXT,
       rating DECIMAL(2,1) DEFAULT 0,
       image VARCHAR(255),
       is_active BOOLEAN DEFAULT TRUE,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
   );
   ```

   **Tabel lainnya** (Reservations, Rooms, Blog Posts, dll.) dapat dibuat dengan struktur serupa.

## Penggunaan

### Untuk Pengguna Biasa:
1. **Registrasi**: Buat akun baru atau login jika sudah memiliki akun
2. **Cari Hotel**: Gunakan form pencarian di halaman utama
3. **Reservasi**: Pilih hotel, tentukan tanggal, dan lengkapi data pemesanan
4. **Pembayaran**: Lakukan pembayaran sesuai instruksi
5. **Konfirmasi**: Terima konfirmasi booking via email/SMS

### Untuk Administrator:
1. **Login Admin**: Akses panel admin dengan akun administrator
2. **Kelola Hotel**: Tambah/edit hotel dan tipe kamar
3. **Kelola Reservasi**: Konfirmasi atau batalkan reservasi
4. **Pantau Aktivitas**: Lihat log aktivitas pengguna
5. **Kelola Konten**: Publikasikan artikel blog

## Struktur Folder

```
jabuta/
├── admin/                 # Panel administrator
│   ├── dashboard.php
│   ├── manage_hotels.php
│   ├── manage_users.php
│   └── ...
├── assets/                # Assets statis
│   ├── css/
│   ├── images/
│   └── uploads/
├── config/                # Konfigurasi aplikasi
│   └── config.php
├── includes/              # File include (header, footer, sidebar)
│   ├── header.php
│   ├── footer.php
│   └── sidebar.php
├── index.php              # Halaman utama
├── login.php              # Halaman login
├── register.php           # Halaman registrasi
├── reservasi.php          # Halaman pemesanan
├── blog.php               # Halaman blog
└── README.md
```

## Troubleshooting

### Masalah Umum:

1. **Error koneksi database**: Periksa konfigurasi di `config/config.php`
2. **Permission error**: Pastikan folder uploads memiliki permission write
3. **Session error**: Periksa konfigurasi PHP session
4. **Upload gambar gagal**: Periksa ukuran file dan tipe file yang diizinkan

### Log Error:
- Cek log error PHP di folder server
- Cek log aktivitas di admin panel

## Kontribusi

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Lisensi

Proyek ini menggunakan lisensi MIT. Lihat file `LICENSE` untuk detail lebih lanjut.

## Kontak

- **Developer**: Jhon Criswando Situmorang
- **Email**: criswando30@gmail.com
- **Website**: https://jabuta.com

---

**Catatan**: Sistem ini masih dalam pengembangan. Jika Anda menemukan bug atau memiliki saran perbaikan, silakan buat issue di repository GitHub atau hubungi tim pengembang.
