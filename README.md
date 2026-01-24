# Buku Tamu Digital Diskominfostaper Kabupaten Karimun

Sistem Buku Tamu Digital untuk Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun. Aplikasi ini terdiri dari website publik yang menampilkan profil dinas dan sistem admin untuk mengelola data tamu dan laporan.

## Fitur Utama

### Website Publik
- **Halaman Profil**: Informasi lengkap tentang Diskominfostaper Kabupaten Karimun
- **Layanan**: Deskripsi layanan yang disediakan oleh masing-masing bidang
- **Galeri**: Dokumentasi kegiatan dan aktivitas dinas
- **Kontak**: Informasi kontak dan alamat kantor
- **Responsive Design**: Menggunakan Bootstrap 5 untuk tampilan yang responsif

### Sistem Admin
- **Dashboard**: Ringkasan data tamu dan instansi
- **Manajemen Data Tamu**: Tambah, edit, hapus, dan lihat data tamu
- **Manajemen Data User**: Kelola akun admin
- **Data Laporan**: Generate dan preview laporan dalam format PDF
- **Manajemen Profil**: Edit profil dan foto profil admin
- **Keamanan**: Sistem login dengan session management

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework CSS**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.0.0
- **PDF Generation**: DomPDF
- **Environment Management**: PHP dotenv

## Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL/MariaDB 5.7 atau lebih tinggi
- Composer (untuk dependency management)
- Web server (Apache/Nginx) atau XAMPP

## Instalasi

1. **Clone atau Download Repository**
   ```bash
   git clone https://github.com/username/bukutamu-diskominfo.git
   cd bukutamu-diskominfo
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Setup Database**
   - Buat database baru di MySQL
   - Import file `db/bukutamu.sql` ke database yang baru dibuat
   - Atau jalankan query SQL dari file tersebut

4. **Konfigurasi Koneksi Database**
   - Edit file `config/koneksi.php`
   - Sesuaikan pengaturan database (host, username, password, nama database)

5. **Setup Environment (Opsional)**
   - Buat file `.env` di root directory
   - Konfigurasi variabel environment jika diperlukan

6. **Akses Aplikasi**
   - Website publik: `http://localhost/bukutamudigitaldiskominfo/`
   - Login admin: `http://localhost/bukutamudigitaldiskominfo/login.php`

## Struktur Database

### Tabel `tb_tamu`
- `id`: Primary key (auto increment)
- `tanggal`: Tanggal kunjungan
- `nama`: Nama tamu
- `alamat`: Alamat tamu
- `instansi`: Asal instansi
- `tujuan`: Tujuan kunjungan
- `bidang`: Bidang yang dituju

### Tabel `user`
- `username`: Username admin (primary key)
- `paswd`: Password (MD5 hash)
- `email`: Email admin
- `nama`: Nama lengkap
- `level`: Level akses (1 = admin)
- `ket`: Keterangan/jabatan
- `last_activity`: Timestamp aktivitas terakhir
- `foto_profil`: Path foto profil

## Penggunaan

### Untuk Admin
1. Login menggunakan akun admin
2. Akses dashboard untuk melihat ringkasan data
3. Kelola data tamu melalui menu "Data Master"
4. Generate laporan melalui menu "Data Laporan"
5. Kelola user admin melalui menu "Data User Admin"

### Default Admin Account
- Username: `admin`
- Password: `admin`

## File Struktur

```
bukutamudigitaldiskominfo/
├── config/
│   └── koneksi.php          # Konfigurasi database
├── css/
│   ├── dashboard.css        # Styling dashboard admin
│   ├── data_laporan.css     # Styling halaman laporan
│   ├── data_tamu.css        # Styling halaman data tamu
│   ├── data_user.css        # Styling halaman data user
│   ├── edit_profile.css     # Styling edit profil
│   ├── login.css            # Styling halaman login
│   ├── profilweb.css        # Styling website publik
│   ├── register.css         # Styling halaman register
│   └── tambah_tamu.css      # Styling tambah tamu
├── db/
│   └── bukutamu.sql         # Schema database
├── img/                     # Gambar dan logo
├── uploads/                 # File upload (foto profil, dll)
├── composer.json            # Dependencies PHP
├── composer.lock            # Lock file composer
├── index.php                # Website publik
├── dashboard.php            # Dashboard admin
├── login.php                # Halaman login
├── register.php             # Halaman register
├── logout.php               # Proses logout
├── data_tamu.php            # Manajemen data tamu
├── data_user.php            # Manajemen data user
├── data_laporan.php         # Halaman laporan
├── preview_laporan.php      # Preview laporan PDF
├── edit_profile.php         # Edit profil admin
├── tambah_tamu.php          # Tambah data tamu
├── edit_tamu.php            # Edit data tamu
├── hapus_tamu.php           # Hapus data tamu
├── edit_user.php            # Edit data user
├── hapus_user.php           # Hapus data user
├── proses_register.php      # Proses registrasi
└── profilweb.php            # Alias untuk index.php
```

## Keamanan

- Sistem menggunakan prepared statements untuk mencegah SQL injection
- Session management untuk autentikasi
- File upload validation untuk keamanan
- HTTPS enforcement pada website publik
- Password hashing menggunakan MD5 

## Pengembangan

### Menambah Fitur Baru
1. Buat file PHP baru sesuai kebutuhan
2. Tambahkan styling di folder `css/` jika diperlukan
3. Update navigasi di `dashboard.php` jika menambah menu baru
4. Pastikan koneksi database menggunakan `config/koneksi.php`

### Best Practices
- Selalu validasi input dari user
- Gunakan prepared statements untuk query database
- Escape output untuk mencegah XSS
- Ikuti konvensi penamaan file dan variabel yang konsisten


## Lisensi

Copyright © 2025 Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun. All rights reserved.

## Kontak

**Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun**
- Email: diskominfostaper@karimunkab.go.id
- Website: https://diskominfostaper.karimunkab.go.id
- Alamat: Jl. Jend. Sudirman, Poros RT 004 RW 001, Kelurahan Darussaalam, Kecamatan Meral Barat, Kabupaten Karimun, Provinsi Kepulauan Riau

## Media Sosial

- Instagram: [@diskominfo_karimun](https://www.instagram.com/diskominfo_karimun/)
- YouTube: [@DiskominfoKarimun](https://www.youtube.com/@DiskominfoKarimun)