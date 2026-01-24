<?php
session_start();

// Pemeriksaan session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'config/koneksi.php';

// Ambil data menu
$query_menu = mysqli_query($koneksi, "SELECT * FROM tb_menu ORDER BY urutan ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu Profil Website</title>
    <link rel="icon" href="img/diskominfotbk.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="css/data_user.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-1">
        <div class="container-fluid d-flex justify-content-between px-3">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#" style="margin-left: 20px;">
                <div class="d-flex flex-column align-items-center">
                    <img src="img/diskominfotbk.jpg" alt="Logo Staper" style="height: 40px; margin-bottom: 5px;">
                    <button class="btn btn-link text-white d-md-none p-0" type="button" onclick="toggleSidebar()" style="font-size: 12px;">
                        <i class="fas fa-bars me-1"></i>Menu
                    </button>
                </div>
                <span class="ms-3">Buku Tamu Diskominfo Kabupaten Karimun</span>
            </a>
            <div class="d-flex align-items-center ms-auto me-3">
                <div class="search-container me-4">
                    <input class="form-control" type="search" placeholder="Pencarian..." aria-label="Search" style="width: 250px;">
                    <i class="fas fa-search search-icon"></i>
                </div>
                <div class="dropdown">
                    <button class="btn btn-link text-white" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle fa-lg"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="profilweb.php"><i class="fas fa-globe me-2"></i>Kembali Ke Halaman Profil WEB</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid p-0">
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
        <div class="row g-0">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-2 d-none d-md-block sidebar p-3">
                <div class="user-info text-center mb-4 position-relative">
                    <div class="position-relative d-inline-block">
                        <?php if (isset($_SESSION['foto_profil']) && !empty($_SESSION['foto_profil'])): ?>
                            <img src="<?php echo $_SESSION['foto_profil']; ?>" alt="Profile Picture" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#profileModal">
                        <?php else: ?>
                            <i class="fas fa-user-circle fa-3x mb-2" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#profileModal"></i>
                        <?php endif; ?>
                        <button class="btn btn-sm btn-outline-primary position-absolute top-0 end-0 rounded-circle p-1" onclick="window.location.href='edit_profile.php'" title="Edit Profile" style="width: 24px; height: 24px; font-size: 10px;">
                            <i class="fas fa-edit"></i>
                        </button>
                    </div>
                    <p class="mb-1 fw-bold"><?php echo $_SESSION['username']; ?></p>
                    <p class="mb-0 small"><?php echo $_SESSION['email']; ?></p>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="#dataMasterSubmenu" data-bs-toggle="collapse" aria-expanded="false">
                            <i class="fas fa-database me-2"></i>Data Master <span class="caret"></span>
                        </a>
                        <ul class="collapse nav flex-column ms-3" id="dataMasterSubmenu">
                            <li class="nav-item mb-2">
                                <a class="nav-link" href="data_tamu.php">Data Tamu & Instansi</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="data_laporan.php"><i class="fas fa-file-alt me-2"></i>Data Laporan</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="data_user.php"><i class="fas fa-user me-2"></i>Data User Admin</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link active" href="kelola_menu.php"><i class="fas fa-bars me-2"></i>Kelola Menu Website</a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-4">
                <div class="content-header">
                    <h1 class="fw-bold mb-0">Kelola Menu Profil Website</h1>
                    <p class="mb-0 text-muted">Kelola menu navigasi pada halaman profil website</p>
                </div>

                <?php
                if (isset($_GET['success'])) {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>Menu berhasil ' . ($_GET['success'] == 'tambah' ? 'ditambahkan' : ($_GET['success'] == 'edit' ? 'diubah' : 'dihapus')) . '!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
                if (isset($_GET['error'])) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>Terjadi kesalahan: ' . htmlspecialchars($_GET['error']) . '
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
                ?>

                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Daftar Menu</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahMenuModal">
                            <i class="fas fa-plus me-2"></i>Tambah Menu
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="menuTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Menu</th>
                                        <th>Link</th>
                                        <th>Urutan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($menu = mysqli_fetch_assoc($query_menu)) {
                                        $status_badge = $menu['status'] == 'aktif' ? 'success' : 'secondary';
                                        $status_text = $menu['status'] == 'aktif' ? 'Aktif' : 'Nonaktif';
                                        echo '<tr>';
                                        echo '<td>' . $no++ . '</td>';
                                        echo '<td>' . htmlspecialchars($menu['nama_menu']) . '</td>';
                                        echo '<td>' . htmlspecialchars($menu['link']) . '</td>';
                                        echo '<td>' . $menu['urutan'] . '</td>';
                                        echo '<td><span class="badge bg-' . $status_badge . '">' . $status_text . '</span></td>';
                                        echo '<td>';
                                        echo '<button type="button" class="btn btn-sm btn-warning me-1" onclick="editMenu(' . $menu['id'] . ', \'' . htmlspecialchars($menu['nama_menu'], ENT_QUOTES) . '\', \'' . htmlspecialchars($menu['link'], ENT_QUOTES) . '\', ' . $menu['urutan'] . ', \'' . $menu['status'] . '\')">
                                                <i class="fas fa-edit"></i>
                                              </button>';
                                        echo '<button type="button" class="btn btn-sm btn-danger" onclick="hapusMenu(' . $menu['id'] . ', \'' . htmlspecialchars($menu['nama_menu'], ENT_QUOTES) . '\')">
                                                <i class="fas fa-trash"></i>
                                              </button>';
                                        echo '</td>';
                                        echo '</tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Tambah Menu -->
    <div class="modal fade" id="tambahMenuModal" tabindex="-1" aria-labelledby="tambahMenuModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahMenuModalLabel"><i class="fas fa-plus me-2"></i>Tambah Menu Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="proses_menu.php" method="POST">
                    <input type="hidden" name="action" value="tambah">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_menu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_menu" name="nama_menu" required placeholder="Contoh: Beranda, Profil, dll">
                        </div>
                        <div class="mb-3">
                            <label for="link" class="form-label">Link <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="link" name="link" required placeholder="Contoh: #beranda, #profil, dll">
                            <small class="form-text text-muted">Gunakan # untuk anchor link atau URL lengkap untuk link eksternal</small>
                        </div>
                        <div class="mb-3">
                            <label for="urutan" class="form-label">Urutan <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="urutan" name="urutan" required min="1" value="1">
                            <small class="form-text text-muted">Urutan menu akan menentukan posisi menu di navbar</small>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Menu -->
    <div class="modal fade" id="editMenuModal" tabindex="-1" aria-labelledby="editMenuModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMenuModalLabel"><i class="fas fa-edit me-2"></i>Edit Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="proses_menu.php" method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama_menu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nama_menu" name="nama_menu" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_link" class="form-label">Link <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_link" name="link" required>
                            <small class="form-text text-muted">Gunakan # untuk anchor link atau URL lengkap untuk link eksternal</small>
                        </div>
                        <div class="mb-3">
                            <label for="edit_urutan" class="form-label">Urutan <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit_urutan" name="urutan" required min="1">
                        </div>
                        <div class="mb-3">
                            <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_status" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-save me-2"></i>Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Menu -->
    <div class="modal fade" id="hapusMenuModal" tabindex="-1" aria-labelledby="hapusMenuModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="hapusMenuModalLabel"><i class="fas fa-trash me-2"></i>Hapus Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="proses_menu.php" method="POST">
                    <input type="hidden" name="action" value="hapus">
                    <input type="hidden" name="id" id="hapus_id">
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus menu <strong id="hapus_nama_menu"></strong>?</p>
                        <p class="text-danger"><small>Perhatian: Tindakan ini tidak dapat dibatalkan!</small></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-2"></i>Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#menuTable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
                }
            });
        });

        function editMenu(id, nama_menu, link, urutan, status) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama_menu').value = nama_menu;
            document.getElementById('edit_link').value = link;
            document.getElementById('edit_urutan').value = urutan;
            document.getElementById('edit_status').value = status;
            var editModal = new bootstrap.Modal(document.getElementById('editMenuModal'));
            editModal.show();
        }

        function hapusMenu(id, nama_menu) {
            document.getElementById('hapus_id').value = id;
            document.getElementById('hapus_nama_menu').textContent = nama_menu;
            var hapusModal = new bootstrap.Modal(document.getElementById('hapusMenuModal'));
            hapusModal.show();
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const isHidden = sidebar.classList.contains('d-none');

            if (window.innerWidth <= 767.98) {
                if (isHidden) {
                    sidebar.classList.remove('d-none');
                    sidebar.classList.add('d-block', 'show');
                    overlay.classList.add('show');
                } else {
                    sidebar.classList.remove('d-block', 'show');
                    sidebar.classList.add('d-none');
                    overlay.classList.remove('show');
                }
            } else {
                if (isHidden) {
                    sidebar.classList.remove('d-none');
                    sidebar.classList.add('d-block');
                } else {
                    sidebar.classList.remove('d-block');
                    sidebar.classList.add('d-none');
                }
            }
        }
    </script>
</body>
</html>
