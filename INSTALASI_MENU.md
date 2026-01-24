# Instalasi Admin Panel Menu Profil Website

## Langkah-langkah Instalasi

### 1. Import Tabel Database

Jalankan file SQL berikut di phpMyAdmin atau MySQL client Anda:

```
db/tb_menu.sql
```

Atau jalankan query berikut secara manual:

```sql
CREATE TABLE IF NOT EXISTS `tb_menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_menu` varchar(100) NOT NULL,
  `link` varchar(255) NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert data menu default
INSERT INTO `tb_menu` (`nama_menu`, `link`, `urutan`, `status`) VALUES
('Beranda', '#beranda', 1, 'aktif'),
('Profil', '#profil', 2, 'aktif'),
('Layanan', '#layanan', 3, 'aktif'),
('Galeri', '#galery', 4, 'aktif'),
('Kontak', '#kontak', 5, 'aktif');
```

### 2. Akses Admin Panel

Setelah login ke dashboard, Anda dapat mengakses halaman **Kelola Menu Website** melalui:

- Sidebar menu: **Kelola Menu Website**
- Atau langsung akses: `kelola_menu.php`

### 3. Fitur Admin Panel

#### Fitur yang Tersedia:
- ✅ **Tambah Menu Baru**: Tambahkan menu baru dengan nama, link, urutan, dan status
- ✅ **Edit Menu**: Ubah informasi menu yang sudah ada
- ✅ **Hapus Menu**: Hapus menu yang tidak diperlukan
- ✅ **Atur Urutan**: Tentukan urutan tampilan menu dengan field urutan
- ✅ **Aktif/Nonaktif**: Kontrol tampilan menu dengan status aktif/nonaktif

#### Cara Menggunakan:
1. **Tambah Menu**: Klik tombol "Tambah Menu" → Isi form → Klik "Simpan"
2. **Edit Menu**: Klik tombol edit (ikon pensil) → Ubah data → Klik "Update"
3. **Hapus Menu**: Klik tombol hapus (ikon trash) → Konfirmasi → Klik "Hapus"

### 4. Format Link Menu

- **Anchor Link**: Gunakan `#` diikuti ID section (contoh: `#beranda`, `#profil`)
- **Link Eksternal**: Gunakan URL lengkap (contoh: `https://example.com`)

### 5. Catatan Penting

- Menu yang berstatus **"nonaktif"** tidak akan ditampilkan di halaman profil website
- Urutan menu menentukan posisi menu di navbar (angka lebih kecil = lebih kiri)
- Perubahan menu akan langsung terlihat di halaman `profilweb.php` dan `index.php`

## Troubleshooting

Jika menu tidak muncul:
1. Pastikan tabel `tb_menu` sudah dibuat
2. Pastikan ada data menu dengan status "aktif"
3. Periksa koneksi database di `config/koneksi.php`
4. Pastikan file `profilweb.php` dan `index.php` sudah diupdate
