# Perbedaan Admin Panel Buku Tamu vs Admin Panel Website

## ✅ **Admin Panel BUKU TAMU** (Untuk Mengelola Data Tamu)

### File-file:
- **Login**: `login.php`
- **Dashboard**: `dashboard.php`
- **Kelola Data**: `data_tamu.php`, `data_laporan.php`, `data_user.php`
- **Session**: `$_SESSION['username']`

### Fitur:
- ✅ Kelola data tamu & instansi
- ✅ Data laporan (mingguan, bulanan, tahunan)
- ✅ Kelola user: tambah, edit, hapus, dan atur level (Admin atau Petugas)
- ✅ Statistik tamu dan instansi

### Akses:
```
http://localhost/Bukutamudigitaldiskominfo/login.php
```

---

## ✅ **Admin Panel WEBSITE** (Untuk Mengelola Konten Website)

### File-file:
- **Login**: `admin_website_login.php`
- **Dashboard**: `admin_website_dashboard.php`
- **Kelola Menu**: `admin_website_menu.php`
- **Session**: `$_SESSION['admin_website']`

### Fitur:
- ✅ Kelola menu website (tambah, edit, hapus)
- ✅ Atur urutan menu
- ✅ Aktif/nonaktif menu
- ✅ Kelola logo, foto depan, dan teks beranda
- ✅ Kelola profil, layanan, galeri, dan kontak

### Akses:
```
http://localhost/Bukutamudigitaldiskominfo/admin_website_login.php
```

---

## 🔒 **Pemisahan Session**

### Admin Buku Tamu:
```php
// Session yang digunakan
$_SESSION['username']
$_SESSION['level']
$_SESSION['nama']
$_SESSION['email']
```

### Admin Website:
```php
// Session yang digunakan (BERBEDA)
$_SESSION['admin_website']
$_SESSION['admin_website_username']
$_SESSION['admin_website_nama']
$_SESSION['admin_website_email']
```

**Kedua session TIDAK saling mengganggu!**

---

## 📊 **Perbandingan**

| Aspek | Admin Buku Tamu | Admin Website |
|-------|----------------|--------------|
| **Tujuan** | Mengelola data tamu | Mengelola konten website |
| **Login** | `login.php` | `admin_website_login.php` |
| **Dashboard** | `dashboard.php` | `admin_website_dashboard.php` |
| **Session** | `$_SESSION['username']` | `$_SESSION['admin_website']` |
| **Fokus** | Data tamu, laporan | Menu website |
| **Bisa Login Bersamaan?** | ✅ Ya | ✅ Ya |

---

## 🎯 **Cara Menggunakan**

### 1. Login Admin Buku Tamu:
- Buka: `login.php`
- Login dengan username & password admin
- Akan masuk ke dashboard buku tamu
- Bisa kelola data tamu, laporan, dll

### 2. Login Admin Website:
- Buka: `admin_website_login.php`
- Login dengan username & password admin (bisa sama)
- Akan masuk ke dashboard website
- Bisa kelola menu website

### 3. Login Bersamaan:
- ✅ Bisa login di 2 tab browser berbeda
- ✅ Tidak saling mengganggu
- ✅ Session terpisah 100%

---

## ⚠️ **Catatan Penting**

1. **User yang sama bisa login ke kedua admin panel**
   - Admin buku tamu dan admin website menggunakan database user yang sama
   - Tapi session-nya berbeda

2. **Tidak bisa akses silang**
   - Jika login di admin buku tamu, tidak bisa langsung akses admin website
   - Harus login terpisah di `admin_website_login.php`

3. **Akun dibuat oleh admin**
   - Tidak ada pendaftaran mandiri. Tambah akun lewat menu User Admin
   - Setelah 5 kali salah password, login akun itu ditahan 15 menit

4. **Logout terpisah**
   - Logout dari admin buku tamu tidak mempengaruhi admin website
   - Logout dari admin website tidak mempengaruhi admin buku tamu

---

## 📝 **Kesimpulan**

✅ **Admin Panel Website = TERPISAH 100% dari Admin Buku Tamu**

- Login berbeda
- Session berbeda  
- Dashboard berbeda
- Fitur berbeda
- Tidak saling mengganggu
