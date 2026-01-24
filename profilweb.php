<?php
include 'config/koneksi.php';
include 'config/functions_konten.php';

$query_tamu = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah_tamu FROM tb_tamu");
$data_tamu = mysqli_fetch_assoc($query_tamu);
$jumlah_tamu = $data_tamu['jumlah_tamu'];

// Ambil konten dari database
$konten_beranda = getKontenArray($koneksi, 'beranda');
$konten_profil = getKontenArray($koneksi, 'profil');
$konten_layanan = getKontenArray($koneksi, 'layanan');
$konten_galeri = getKontenArray($koneksi, 'galeri');
$konten_kontak = getKontenArray($koneksi, 'kontak');

// Ambil logo dari database
$logo_path = 'img/diskominfotbk.jpg'; // default
$query_logo = mysqli_query($koneksi, "SELECT konten FROM tb_konten_website WHERE section = 'general' AND field = 'logo'");
if ($query_logo && mysqli_num_rows($query_logo) > 0) {
    $logo_data = mysqli_fetch_assoc($query_logo);
    if (!empty($logo_data['konten']) && file_exists($logo_data['konten'])) {
        $logo_path = $logo_data['konten'];
    }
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

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Logo Staper">
                Diskominfostaper Kabupaten Karimun
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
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
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="hero-section">
        <div class="container text-center">
            <div class="hero-content">
                <h1 class="display-3 fw-bold mb-4 text-white animate-fade-in"><?php echo htmlspecialchars($konten_beranda['judul_utama'] ?? 'Selamat Datang di Diskominfostaper Kabupaten Karimun'); ?></h1>
                <p class="lead mb-4 text-white-50 fs-4 animate-fade-in-delay"><?php echo htmlspecialchars($konten_beranda['deskripsi_utama'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun'); ?></p>
                <p class="mb-5 fs-5 text-white animate-fade-in-delay-2"><?php echo htmlspecialchars($konten_beranda['deskripsi_lengkap'] ?? 'Menyediakan layanan komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah dan pelayanan masyarakat'); ?></p>
                <div class="hero-buttons animate-fade-in-delay-3">
                    <a href="<?php echo htmlspecialchars($konten_beranda['tombol_1_link'] ?? '#layanan'); ?>" class="btn btn-light btn-lg me-3"><?php echo htmlspecialchars($konten_beranda['tombol_1_text'] ?? 'Lihat Layanan'); ?></a>
                    <a href="<?php echo htmlspecialchars($konten_beranda['tombol_2_link'] ?? '#kontak'); ?>" class="btn btn-outline-light btn-lg"><?php echo htmlspecialchars($konten_beranda['tombol_2_text'] ?? 'Hubungi Kami'); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Profil Section -->
    <section id="profil" class="py-5 bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="mb-4 text-white"><?php echo htmlspecialchars($konten_profil['judul_section'] ?? 'Profil Dinas Komunikasi Informatika Statistik dan Persandian'); ?></h2>
                    <p class="lead text-white"><?php echo htmlspecialchars($konten_profil['deskripsi_section'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun adalah instansi pemerintah yang bertugas dalam bidang komunikasi, informatika, statistik, dan persandian untuk mendukung pembangunan daerah.'); ?></p>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-building text-primary me-2"></i>Tentang Kami</h5>
                            <p><?php echo nl2br(htmlspecialchars($konten_profil['tentang_kami'] ?? 'Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun merupakan unsur pelaksana otonomi daerah yang membantu Bupati dalam melaksanakan urusan pemerintahan daerah di bidang komunikasi dan informatika. Kami berkomitmen untuk memberikan pelayanan prima dalam pengelolaan informasi, komunikasi, statistik, dan keamanan data untuk masyarakat Kabupaten Karimun.')); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-users text-success me-2"></i>Visi & Misi</h5>
                            <p><strong>Visi:</strong> <?php echo htmlspecialchars($konten_profil['visi'] ?? 'Terwujudnya tata kelola komunikasi, informatika, statistik, dan persandian yang handal untuk mendukung pembangunan daerah yang berkualitas.'); ?></p>
                            <p><strong>Misi:</strong> <?php echo htmlspecialchars($konten_profil['misi'] ?? 'Memberikan layanan komunikasi, informatika, statistik, dan persandian yang profesional, inovatif, dan terpercaya untuk kemajuan Kabupaten Karimun.'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-tasks text-info me-2"></i>Fungsi Utama</h5>
                            <div class="row">
                                <?php
                                $fungsi_utama = $konten_profil['fungsi_utama'] ?? 'Penyusunan kebijakan teknis komunikasi dan informatika|Pengelolaan sistem informasi pemerintah daerah|Penyediaan data dan informasi statistik|Pengamanan informasi dan persandian|Pengembangan infrastruktur TIK|Layanan komunikasi publik|Koordinasi kegiatan antar perangkat daerah|Pembinaan dan pengawasan teknis';
                                $fungsi_array = explode('|', $fungsi_utama);
                                $mid = ceil(count($fungsi_array) / 2);
                                ?>
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <?php for ($i = 0; $i < $mid; $i++): ?>
                                            <li><i class="fas fa-check-circle text-success me-2"></i><?php echo htmlspecialchars($fungsi_array[$i] ?? ''); ?></li>
                                        <?php endfor; ?>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <?php for ($i = $mid; $i < count($fungsi_array); $i++): ?>
                                            <li><i class="fas fa-check-circle text-success me-2"></i><?php echo htmlspecialchars($fungsi_array[$i] ?? ''); ?></li>
                                        <?php endfor; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan Section -->
    <section id="layanan" class="py-5 bg-primary">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-white"><?php echo htmlspecialchars($konten_layanan['judul_section'] ?? 'Layanan Yang Diberikan'); ?></h2>
                <p class="lead text-white-50"><?php echo htmlspecialchars($konten_layanan['deskripsi_section'] ?? 'Layanan yang kami berikan untuk masyarakat dan instansi berdasarkan bidang'); ?></p>
            </div>
            <?php
            // Cek apakah tabel tb_layanan ada
            $table_layanan_exists = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_layanan'");
            if (mysqli_num_rows($table_layanan_exists) > 0) {
                $query_layanan_data = mysqli_query($koneksi, "SELECT * FROM tb_layanan WHERE status = 'aktif' ORDER BY urutan ASC");
                $total_layanan = mysqli_num_rows($query_layanan_data);
                $counter = 0;
                
                if ($total_layanan > 0) {
                    // Tampilkan 3 layanan pertama di row pertama
                    echo '<div class="row g-4">';
                    while ($layanan = mysqli_fetch_assoc($query_layanan_data)) {
                        $counter++;
                        // Setelah 3 layanan, tutup row dan buka row baru dengan justify-content-center
                        if ($counter == 4) {
                            echo '</div><div class="row g-4 justify-content-center mt-4">';
                        }
                        
                        $daftar = explode('|', $layanan['daftar_layanan']);
                        ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="<?php echo htmlspecialchars($layanan['icon']); ?> fa-3x text-<?php echo htmlspecialchars($layanan['icon_color']); ?> mb-3"></i>
                                    <h5 class="card-title fw-bold"><?php echo htmlspecialchars($layanan['nama_bidang']); ?></h5>
                                    <ul class="list-unstyled">
                                        <?php foreach ($daftar as $item): ?>
                                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i><?php echo htmlspecialchars(trim($item)); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    echo '</div>';
                } else {
                    // Fallback jika tidak ada data
                    ?>
                    <div class="text-center text-white">
                        <p>Belum ada data layanan.</p>
                    </div>
                    <?php
                }
            } else {
                // Fallback jika tabel belum ada - tampilkan default
                ?>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-building fa-3x text-primary mb-3"></i>
                                <h5 class="card-title fw-bold">Bidang Sekretariat & Umum</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Administrasi dan Tata Usaha</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Manajemen Kepegawaian</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Pengelolaan Keuangan</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-laptop fa-3x text-danger mb-3"></i>
                                <h5 class="card-title fw-bold">Bidang TIK</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Pengembangan Sistem Informasi</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Manajemen Data dan Basis Data</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Pengembangan Aplikasi</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-chart-line fa-3x text-secondary mb-3"></i>
                                <h5 class="card-title fw-bold">Bidang Statistik & Persandian</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Penyusunan Data Statistik Daerah</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Analisis Data untuk Perencanaan</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Publikasi Statistik</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </section>

    <!-- Galery Section -->
    <section id="galery" class="py-5 bg-primary">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-white"><?php echo htmlspecialchars($konten_galeri['judul_section'] ?? 'Galeri'); ?></h2>
                <p class="lead text-white-50"><?php echo htmlspecialchars($konten_galeri['deskripsi_section'] ?? 'Dokumentasi Kegiatan Diskominfostaper Kabupaten Karimun'); ?></p>
            </div>
            <div class="row g-4">
                <?php
                // Cek apakah tabel tb_galeri ada
                $table_galeri_exists = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_galeri'");
                if (mysqli_num_rows($table_galeri_exists) > 0) {
                    $query_galeri_data = mysqli_query($koneksi, "SELECT * FROM tb_galeri WHERE status = 'aktif' ORDER BY urutan ASC");
                    if (mysqli_num_rows($query_galeri_data) > 0) {
                        while ($galeri = mysqli_fetch_assoc($query_galeri_data)) {
                            ?>
                            <div class="col-lg-4 col-md-6">
                                <div class="card h-100 gallery-card">
                                    <div class="card-img-wrapper">
                                        <img src="<?php echo htmlspecialchars($galeri['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($galeri['judul']); ?>">
                                        <div class="card-img-overlay">
                                            <i class="fas fa-search-plus overlay-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        // Fallback jika tidak ada data
                        for ($i = 1; $i <= 6; $i++) {
                            echo '<div class="col-lg-4 col-md-6"><div class="card h-100 gallery-card"><div class="card-img-wrapper"><img src="img/dokumentasidiskominfo' . $i . '.jpeg" class="card-img-top" alt="dokumentasi ' . $i . '"><div class="card-img-overlay"><i class="fas fa-search-plus overlay-icon"></i></div></div></div></div>';
                        }
                    }
                } else {
                    // Fallback jika tabel belum ada
                    for ($i = 1; $i <= 6; $i++) {
                        echo '<div class="col-lg-4 col-md-6"><div class="card h-100 gallery-card"><div class="card-img-wrapper"><img src="img/dokumentasidiskominfo' . $i . '.jpeg" class="card-img-top" alt="dokumentasi ' . $i . '"><div class="card-img-overlay"><i class="fas fa-search-plus overlay-icon"></i></div></div></div></div>';
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Kontak Section -->
    <section id="kontak" class="py-5 bg-primary">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-white"><?php echo htmlspecialchars($konten_kontak['judul_section'] ?? 'Informasi Kontak'); ?></h2>
                <p class="lead text-white-50"><?php echo htmlspecialchars($konten_kontak['deskripsi_section'] ?? 'Hubungi kami untuk informasi lebih lanjut'); ?></p>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-map-marker-alt fa-lg"></i>
                                </div>
                                <h5 class="card-title mb-0 fw-bold">Alamat Kantor</h5>
                            </div>
                            <p class="card-text mb-0"><?php echo nl2br(htmlspecialchars($konten_kontak['alamat'] ?? 'Jl. Jend. Sudirman, Poros RT 004 RW 001<br>Kelurahan Darussaalam, Kecamatan Meral Barat, Kabupaten Karimun<br>Provinsi Kepulauan Riau')); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-phone fa-lg"></i>
                                </div>
                                <h5 class="card-title mb-0 fw-bold">Kontak</h5>
                            </div>
                            <p class="card-text mb-0">
                                <strong>Email:</strong> <?php echo htmlspecialchars($konten_kontak['email'] ?? 'diskominfostaper@karimunkab.go.id'); ?><br>
                                <strong>Website Informasi:</strong> <a href="<?php echo htmlspecialchars($konten_kontak['website'] ?? 'https://diskominfostaper.karimunkab.go.id'); ?>" target="_blank" class="text-decoration-none"><?php echo htmlspecialchars(str_replace(['https://', 'http://'], '', $konten_kontak['website'] ?? 'diskominfostaper.karimunkab.go.id')); ?></a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-white py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-6 mb-4">
                    <div class="footer-logo mb-3">
                        <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Logo" class="img-fluid rounded-circle shadow" style="max-width: 80px; border: 3px solid rgba(255,255,255,0.3);">
                    </div>
                    <h5 class="fw-bold mb-3">Diskominfostaper Kabupaten Karimun</h5>
                    <p class="mb-0 opacity-75">Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun</p>
                </div>
                <div class="col-lg-6 mb-4">
                    <h5 class="fw-bold mb-4">Media Sosial Kami</h5>
                    <div class="social-links d-flex justify-content-center mb-3">
                        <a href="<?php echo htmlspecialchars($konten_kontak['instagram'] ?? 'https://www.instagram.com/diskominfo_karimun/'); ?>" class="text-white me-4" target="_blank" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="<?php echo htmlspecialchars($konten_kontak['youtube'] ?? 'https://www.youtube.com/@DiskominfoKarimun'); ?>" class="text-white" target="_blank" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                    <p class="mb-0 opacity-75">Dapatkan informasi terbaru melalui media sosial kami</p>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="text-center">
                <p class="mb-2 opacity-75">&copy; 2025 Dinas Komunikasi Informatika Statistik dan Persandian Kabupaten Karimun. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Loading Screen -->
    <div id="loading" class="loading">
        <div class="spinner"></div>
    </div>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top" title="Kembali ke atas">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Loading screen
        window.addEventListener('load', function() {
            const loading = document.getElementById('loading');
            setTimeout(() => {
                loading.classList.add('hidden');
            }, 500);
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();

                // Remove active class from all nav links
                document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
                    link.classList.remove('active');
                });

                // Add active class to clicked link
                this.classList.add('active');

                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Intersection Observer for fade-in animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        // Add fade-in class to sections
        document.querySelectorAll('section').forEach(section => {
            section.classList.add('fade-in');
            observer.observe(section);
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow');
            } else {
                navbar.classList.remove('shadow');
            }
        });

        // Back to top button
        const backToTopButton = document.getElementById('backToTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopButton.classList.add('show');
            } else {
                backToTopButton.classList.remove('show');
            }
        });

        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });


        // Gallery hover effect enhancement
        document.querySelectorAll('.gallery-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Add parallax effect to hero section
        window.addEventListener('scroll', function() {
            const scrolled = window.scrollY;
            const heroSection = document.querySelector('.hero-section');
            if (heroSection) {
                heroSection.style.backgroundPositionY = -(scrolled * 0.5) + 'px';
            }
        });
    </script>
</body>
</html>
