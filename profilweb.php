<?php
include_once 'config/koneksi.php';
include_once 'config/functions_konten.php';

$query_tamu = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah_tamu FROM tb_tamu");
$data_tamu = mysqli_fetch_assoc($query_tamu);
$jumlah_tamu = $data_tamu['jumlah_tamu'];

// Ambil konten dari database
$konten_beranda = getKontenArray($koneksi, 'beranda');
$foto_depan = foto_depan($konten_beranda);
[$foto_lebar, $foto_tinggi] = getimagesize($foto_depan) ?: [960, 1280];
$konten_profil = getKontenArray($koneksi, 'profil');
$konten_layanan = getKontenArray($koneksi, 'layanan');
$konten_galeri = getKontenArray($koneksi, 'galeri');
$konten_kontak = getKontenArray($koneksi, 'kontak');

// Ambil logo dari database
$logo_path = getKontenArray($koneksi, 'general')['logo'] ?? '';
if (!$logo_path || !is_file($logo_path)) {
    $logo_path = 'img/diskominfotbk.jpg'; // default
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Diskominfostaper Kabupaten Karimun</title>
    <link rel="icon" href="<?php echo htmlspecialchars($logo_path); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/profilweb.css" rel="stylesheet">
</head>
<body>
    <header class="site-nav navbar navbar-expand-lg sticky-top" id="siteNav">
        <div class="container">
            <a class="navbar-brand" href="#beranda">
                <?php if ($logo_path === 'img/diskominfotbk.jpg'): ?><span class="logo-mark" aria-hidden="true"></span><?php else: ?><img src="<?php echo htmlspecialchars($logo_path); ?>" alt=""><?php endif; ?>
                <span><strong>Diskominfostaper</strong><small>Kabupaten Karimun</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
                <i class="fas fa-bars"></i>
            </button>
            <nav class="collapse navbar-collapse" id="navbarNav" aria-label="Menu utama">
                <ul class="navbar-nav ms-auto">
                    <?php
                    // Cek apakah tabel tb_menu ada
                    $table_exists = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_menu'");
                    if (mysqli_num_rows($table_exists) > 0) {
                        // Ambil menu dari database yang aktif saja, urutkan berdasarkan urutan
                        $query_menu = mysqli_query($koneksi, "SELECT * FROM tb_menu WHERE status = 'aktif' ORDER BY urutan ASC");
                        if ($query_menu) {
                            while ($menu = mysqli_fetch_assoc($query_menu)) {
                                echo '<li class="nav-item"><a class="nav-link" href="' . htmlspecialchars($menu['link']) . '">' . htmlspecialchars($menu['nama_menu']) . '</a></li>';
                            }
                        } else {
                            // Fallback menu default jika query gagal
                            echo '<li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>';
                            echo '<li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>';
                            echo '<li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>';
                            echo '<li class="nav-item"><a class="nav-link" href="#galery">Galeri</a></li>';
                            echo '<li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>';
                        }
                    } else {
                        // Fallback menu default jika tabel belum ada
                        echo '<li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="#galery">Galeri</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>';
                    }
                    ?>
                </ul>
            </nav>
        </div>
    </header>

    <section id="beranda" class="hero">
        <div class="container">
            <div class="hero-text">
                <h1><?php echo htmlspecialchars($konten_beranda['judul_utama'] ?? 'Selamat Datang di Diskominfostaper Kabupaten Karimun'); ?></h1>
                <p class="hero-dinas"><?php echo htmlspecialchars($konten_beranda['deskripsi_utama'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun'); ?></p>
                <p><?php echo htmlspecialchars($konten_beranda['deskripsi_lengkap'] ?? 'Menyediakan layanan komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah dan pelayanan masyarakat'); ?></p>
                <div class="hero-buttons">
                    <a href="<?php echo htmlspecialchars($konten_beranda['tombol_1_link'] ?? '#layanan'); ?>" class="btn btn-putih"><?php echo htmlspecialchars($konten_beranda['tombol_1_text'] ?? 'Lihat Layanan'); ?></a>
                    <a href="<?php echo htmlspecialchars($konten_beranda['tombol_2_link'] ?? '#kontak'); ?>" class="btn btn-garis"><?php echo htmlspecialchars($konten_beranda['tombol_2_text'] ?? 'Hubungi Kami'); ?></a>
                </div>
            </div>
            <img class="hero-foto" src="<?php echo htmlspecialchars($foto_depan); ?>" alt="<?php echo $foto_depan === FOTO_DEPAN_BAWAAN ? 'Pegawai Diskominfostaper di depan kantor dinas' : 'Diskominfostaper Kabupaten Karimun'; ?>" width="<?php echo $foto_lebar; ?>" height="<?php echo $foto_tinggi; ?>">
        </div>
    </section>

    <section id="profil">
        <div class="container">
            <div class="section-head">
                <h2><?php echo htmlspecialchars($konten_profil['judul_section'] ?? 'Profil Dinas Komunikasi Informatika Statistik dan Persandian'); ?></h2>
                <p><?php echo htmlspecialchars($konten_profil['deskripsi_section'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun adalah instansi pemerintah yang bertugas dalam bidang komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah.'); ?></p>
            </div>
            <div class="profil-grid">
                <div>
                    <h3>Tentang Kami</h3>
                    <p><?php echo nl2br(htmlspecialchars($konten_profil['tentang_kami'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun merupakan unsur pelaksana otonomi daerah yang membantu Bupati dalam melaksanakan urusan pemerintahan daerah di bidang komunikasi dan informatika. Kami berkomitmen untuk memberikan pelayanan prima dalam pengelolaan informasi, komunikasi, statistik, dan keamanan data untuk masyarakat Kabupaten Karimun.')); ?></p>
                </div>
                <div>
                    <h3>Visi</h3>
                    <p><?php echo htmlspecialchars($konten_profil['visi'] ?? 'Terwujudnya tata kelola komunikasi, informatika, statistik, dan persandian yang handal untuk mendukung pembangunan daerah yang berkualitas.'); ?></p>
                    <h3>Misi</h3>
                    <p><?php echo htmlspecialchars($konten_profil['misi'] ?? 'Memberikan layanan komunikasi, informatika, statistik, dan persandian yang profesional, inovatif, dan terpercaya untuk kemajuan Kabupaten Karimun.'); ?></p>
                </div>
            </div>
            <h3>Fungsi Utama</h3>
            <ul class="fungsi">
                <?php
                $fungsi_utama = $konten_profil['fungsi_utama'] ?? 'Penyusunan kebijakan teknis komunikasi dan informatika|Pengelolaan sistem informasi pemerintah daerah|Penyediaan data dan informasi statistik|Pengamanan informasi dan persandian|Pengembangan infrastruktur TIK|Layanan komunikasi publik|Koordinasi kegiatan antar perangkat daerah|Pembinaan dan pengawasan teknis';
                foreach (explode('|', $fungsi_utama) as $fungsi):
                ?>
                <li><?php echo htmlspecialchars(trim($fungsi)); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <section id="layanan" class="latar">
        <div class="container">
            <div class="section-head">
                <h2><?php echo htmlspecialchars($konten_layanan['judul_section'] ?? 'Layanan Yang Diberikan'); ?></h2>
                <p><?php echo htmlspecialchars($konten_layanan['deskripsi_section'] ?? 'Layanan yang kami berikan untuk masyarakat dan instansi berdasarkan bidang'); ?></p>
            </div>
            <?php
            $daftar_bidang = [];
            $table_layanan_exists = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_layanan'");
            if (mysqli_num_rows($table_layanan_exists) > 0) {
                $query_layanan_data = mysqli_query($koneksi, "SELECT * FROM tb_layanan WHERE status = 'aktif' ORDER BY urutan ASC");
                while ($layanan = mysqli_fetch_assoc($query_layanan_data)) {
                    $daftar_bidang[] = $layanan;
                }
            } else {
                // Tampilan bawaan bila tabel belum dibuat
                $daftar_bidang = [
                    ['nama_bidang' => 'Bidang Sekretariat & Umum', 'icon' => 'fas fa-building', 'icon_color' => 'primary', 'daftar_layanan' => 'Administrasi dan Tata Usaha|Manajemen Kepegawaian|Pengelolaan Keuangan'],
                    ['nama_bidang' => 'Bidang TIK', 'icon' => 'fas fa-laptop', 'icon_color' => 'danger', 'daftar_layanan' => 'Pengembangan Sistem Informasi|Manajemen Data dan Basis Data|Pengembangan Aplikasi'],
                    ['nama_bidang' => 'Bidang Statistik & Persandian', 'icon' => 'fas fa-chart-line', 'icon_color' => 'secondary', 'daftar_layanan' => 'Penyusunan Data Statistik Daerah|Analisis Data untuk Perencanaan|Publikasi Statistik'],
                ];
            }
            ?>
            <?php if (!$daftar_bidang): ?>
                <p>Belum ada data layanan.</p>
            <?php endif; ?>
            <div class="layanan-list">
                <?php foreach ($daftar_bidang as $layanan): ?>
                <article>
                    <h3><i class="<?php echo htmlspecialchars($layanan['icon']); ?> text-<?php echo htmlspecialchars($layanan['icon_color']); ?>" aria-hidden="true"></i><?php echo htmlspecialchars($layanan['nama_bidang']); ?></h3>
                    <ul>
                        <?php foreach (explode('|', $layanan['daftar_layanan']) as $item): ?>
                        <li><?php echo htmlspecialchars(trim($item)); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="galery">
        <div class="container">
            <div class="section-head">
                <h2><?php echo htmlspecialchars($konten_galeri['judul_section'] ?? 'Galeri'); ?></h2>
                <p><?php echo htmlspecialchars($konten_galeri['deskripsi_section'] ?? 'Dokumentasi Kegiatan Diskominfostaper Kabupaten Karimun'); ?></p>
            </div>
            <?php
            $daftar_galeri = [];
            $table_galeri_exists = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_galeri'");
            if (mysqli_num_rows($table_galeri_exists) > 0) {
                $query_galeri_data = mysqli_query($koneksi, "SELECT * FROM tb_galeri WHERE status = 'aktif' ORDER BY urutan ASC");
                while ($galeri = mysqli_fetch_assoc($query_galeri_data)) {
                    $daftar_galeri[] = $galeri;
                }
            }
            if (!$daftar_galeri) {
                // Foto bawaan bila galeri masih kosong
                for ($i = 1; $i <= 6; $i++) {
                    $daftar_galeri[] = ['judul' => "Dokumentasi $i", 'gambar' => "img/dokumentasidiskominfo$i.jpeg"];
                }
            }
            ?>
            <div class="galeri">
                <?php foreach ($daftar_galeri as $galeri): ?>
                <button type="button" data-bs-toggle="modal" data-bs-target="#fotoModal" aria-label="Perbesar foto <?php echo htmlspecialchars($galeri['judul']); ?>">
                    <img src="<?php echo htmlspecialchars($galeri['gambar']); ?>" alt="<?php echo htmlspecialchars($galeri['judul']); ?>" loading="lazy">
                </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="kontak" class="latar">
        <div class="container">
            <div class="section-head">
                <h2><?php echo htmlspecialchars($konten_kontak['judul_section'] ?? 'Informasi Kontak'); ?></h2>
                <p><?php echo htmlspecialchars($konten_kontak['deskripsi_section'] ?? 'Hubungi kami untuk informasi lebih lanjut'); ?></p>
            </div>
            <dl class="kontak">
                <div>
                    <dt>Alamat kantor</dt>
                    <dd><?php echo nl2br(htmlspecialchars(str_replace('<br>', "\n", $konten_kontak['alamat'] ?? "Jl. Jend. Sudirman, Poros RT 004 RW 001\nKelurahan Darussaalam, Kecamatan Meral Barat, Kabupaten Karimun\nProvinsi Kepulauan Riau"))); ?></dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd><a href="mailto:<?php echo htmlspecialchars($konten_kontak['email'] ?? 'diskominfostaper@karimunkab.go.id'); ?>"><?php echo htmlspecialchars($konten_kontak['email'] ?? 'diskominfostaper@karimunkab.go.id'); ?></a></dd>
                </div>
                <div>
                    <dt>Website informasi</dt>
                    <dd><a href="<?php echo htmlspecialchars($konten_kontak['website'] ?? 'https://diskominfostaper.karimunkab.go.id'); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars(str_replace(['https://', 'http://'], '', $konten_kontak['website'] ?? 'diskominfostaper.karimunkab.go.id')); ?></a></dd>
                </div>
            </dl>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun</p>
            <div class="sosial">
                <a href="<?php echo htmlspecialchars($konten_kontak['instagram'] ?? 'https://www.instagram.com/diskominfo_karimun/'); ?>" target="_blank" rel="noopener"><i class="fab fa-instagram" aria-hidden="true"></i>Instagram</a>
                <a href="<?php echo htmlspecialchars($konten_kontak['youtube'] ?? 'https://www.youtube.com/@DiskominfoKarimun'); ?>" target="_blank" rel="noopener"><i class="fab fa-youtube" aria-hidden="true"></i>YouTube</a>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="fotoModal" tabindex="-1" aria-label="Foto galeri" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                <img src="img/diskominfotbk.jpg" alt="">
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/profilweb.js"></script>
</body>
</html>
