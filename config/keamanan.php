<?php
// Dimuat paling awal oleh halaman yang memakai sesi: sesi, CSRF, hak akses, query, password, unggahan.

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
    ]);
    session_start();
}
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

/** Kolom tersembunyi yang wajib ada di setiap <form method="POST">. */
function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

// Semua POST dari pengguna yang sudah login harus berasal dari formulir aplikasi ini.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
    && (isset($_SESSION['username']) || isset($_SESSION['admin_website']))
    && !hash_equals($_SESSION['csrf'], is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '')) {
    http_response_code(403);
    exit('Permintaan ditolak. Muat ulang halaman sebelumnya lalu coba lagi.');
}

/** Hanya untuk admin (level 1). Pendaftar baru berlevel 2. */
function wajib_admin()
{
    if (($_SESSION['level'] ?? 0) != 1) {
        header('Location: dashboard.php');
        exit();
    }
}

/**
 * Dipanggil config/koneksi.php: samakan sesi dengan data user terbaru, sehingga akun yang dihapus
 * atau diturunkan levelnya langsung kehilangan akses tanpa menunggu keluar.
 */
function segarkan_sesi($koneksi)
{
    $level = function ($username) use ($koneksi) {
        $user = mysqli_fetch_assoc(db_query($koneksi, 'SELECT level FROM user WHERE username = ?', [$username]));
        return $user['level'] ?? null;
    };
    $halaman = basename($_SERVER['SCRIPT_NAME'] ?? '');

    if (isset($_SESSION['admin_website']) && $level($_SESSION['admin_website_username'] ?? '') != 1) {
        unset($_SESSION['admin_website'], $_SESSION['admin_website_username'], $_SESSION['admin_website_nama'], $_SESSION['admin_website_email']);
        if (str_starts_with($halaman, 'admin_website_')) {
            header('Location: admin_website_login.php');
            exit();
        }
    }
    if (isset($_SESSION['username'])) {
        $_SESSION['level'] = $level($_SESSION['username']);
        if ($_SESSION['level'] === null) {
            unset($_SESSION['username'], $_SESSION['level']);
            if (!preg_match('/^(admin_website_|proses_|cek_)/', $halaman)) {
                header('Location: login.php');
                exit();
            }
        }
    }
}

/** Halaman yang mengubah data tidak boleh dibuka lewat tautan. */
function wajib_post($kembali)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: $kembali");
        exit();
    }
}

/** Query dengan parameter terpisah (?), aman dari SQL injection. */
function db_query($koneksi, $sql, array $param = [])
{
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($param) {
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($param)), ...$param);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    return $hasil === false ? true : $hasil;
}

/** Simpan password dengan password_hash(); kolom lama varchar(50) diperlebar bila perlu. */
function simpan_password($koneksi, $username, $password)
{
    $kolom = mysqli_fetch_assoc(mysqli_query($koneksi, "SHOW COLUMNS FROM user LIKE 'paswd'"));
    if (preg_match('/^varchar\((\d+)\)/i', $kolom['Type'], $m) && $m[1] < 255) {
        mysqli_query($koneksi, 'ALTER TABLE user MODIFY paswd varchar(255) NOT NULL');
    }
    db_query($koneksi, 'UPDATE user SET paswd = ? WHERE username = ?', [password_hash($password, PASSWORD_DEFAULT), $username]);
}

const LOGIN_JEDA = 15 * 60; // detik
const LOGIN_MAKS_AKUN = 5;  // percobaan gagal per username dari satu alamat IP
const LOGIN_MAKS_IP = 30;   // percobaan gagal per alamat IP, untuk semua username

/**
 * Catat percobaan login, lalu kembalikan false bila batasnya sudah terlampaui.
 * Dicatat sebelum password dicek supaya percobaan serentak ikut terhitung.
 */
function boleh_login($koneksi, $username)
{
    mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS `tb_login_gagal` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL,
        `ip` varchar(45) NOT NULL,
        `waktu` int(11) NOT NULL,
        PRIMARY KEY (`id`),
        KEY `ip` (`ip`, `waktu`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $ip = $_SERVER['REMOTE_ADDR'];
    $batas = time() - LOGIN_JEDA;
    db_query($koneksi, 'DELETE FROM tb_login_gagal WHERE waktu <= ?', [$batas]);
    db_query($koneksi, 'INSERT INTO tb_login_gagal (username, ip, waktu) VALUES (?, ?, ?)', [mb_substr($username, 0, 50), $ip, time()]);
    $id = mysqli_insert_id($koneksi);

    $jumlah = mysqli_fetch_assoc(db_query($koneksi, 'SELECT COUNT(*) AS ip, COALESCE(SUM(username = ?), 0) AS akun FROM tb_login_gagal WHERE ip = ?', [mb_substr($username, 0, 50), $ip]));
    if ($jumlah['akun'] > LOGIN_MAKS_AKUN || $jumlah['ip'] > LOGIN_MAKS_IP) {
        // Percobaan yang ditolak tidak dihitung, jadi jedanya tidak bertambah panjang.
        db_query($koneksi, 'DELETE FROM tb_login_gagal WHERE id = ?', [$id]);
        return false;
    }
    return true;
}

/** Login berhasil: hapus catatan gagal untuk akun ini. */
function lupakan_gagal_login($koneksi, $username)
{
    db_query($koneksi, 'DELETE FROM tb_login_gagal WHERE username = ? AND ip = ?', [mb_substr($username, 0, 50), $_SERVER['REMOTE_ADDR']]);
}

/** Buat akun baru. Mengembalikan null bila berhasil, atau 'username', 'email' (sudah dipakai), 'gagal'. */
function buat_user($koneksi, $username, $email, $nama, $password, $level, $ket)
{
    if ($username === '' || mb_strlen($username) > 25 || $email === '') {
        return 'gagal';
    }
    foreach (['username' => $username, 'email' => $email] as $kolom => $isi) {
        if (mysqli_num_rows(db_query($koneksi, "SELECT username FROM user WHERE $kolom = ?", [$isi])) > 0) {
            return $kolom;
        }
    }
    try {
        // Password diisi oleh simpan_password().
        mysqli_begin_transaction($koneksi);
        db_query($koneksi, "INSERT INTO user (username, email, nama, paswd, level, ket) VALUES (?, ?, ?, '', ?, ?)", [$username, $email, $nama, $level, $ket]);
        simpan_password($koneksi, $username, $password);
        mysqli_commit($koneksi);
    } catch (mysqli_sql_exception $e) {
        mysqli_rollback($koneksi);
        return 'gagal';
    }
    return null;
}

/** Cek password. Hash MD5 lama tetap diterima dan langsung diganti dengan yang kuat. */
function cek_password($koneksi, $user, $password)
{
    if (!$user) {
        return false;
    }
    if (preg_match('/^[a-f0-9]{32}$/i', $user['paswd'])) {
        if (!hash_equals(strtolower($user['paswd']), md5($password))) {
            return false;
        }
        simpan_password($koneksi, $user['username'], $password);
        return true;
    }
    return password_verify($password, $user['paswd']);
}

/** Simpan gambar unggahan dengan nama acak. Mengembalikan path, atau null bila bukan gambar. */
function simpan_gambar($file, $folder)
{
    $jenis = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !isset($jenis[$info[2]])) {
        return null;
    }
    $tujuan = $folder . '/' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $jenis[$info[2]];
    return move_uploaded_file($file['tmp_name'], $tujuan) ? $tujuan : null;
}
