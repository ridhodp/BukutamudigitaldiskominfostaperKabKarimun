<?php
require_once __DIR__ . '/../vendor/autoload.php';

// Baca file .env bila ada; di server tanpa .env variabel diambil dari environment.
Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

function env_value(array $names, $default = '')
{
    foreach ($names as $name) {
        $value = $_ENV[$name] ?? getenv($name);
        if ($value !== false && $value !== null && $value !== '') {
            return $value;
        }
    }
    return $default;
}

function buka_koneksi()
{
    $db = mysqli_connect(
        env_value(['DB_HOST', 'MYSQLHOST'], 'localhost'),
        env_value(['DB_USER', 'MYSQLUSER'], 'root'),
        env_value(['DB_PASS', 'MYSQLPASSWORD']),
        env_value(['DB_NAME', 'MYSQLDATABASE'], 'bukutamu'),
        (int) env_value(['DB_PORT', 'MYSQLPORT'], 3306)
    );
    if (!$db) {
        die("Tidak bisa terhubung ke database");
    }
    return $db;
}

// Mode demo online: data contoh direset otomatis tiap DEMO_RESET_MINUTES menit.
$demo_reset_minutes = (int) env_value(['DEMO_RESET_MINUTES'], 0);
if ($demo_reset_minutes > 0 && PHP_SAPI !== 'cli') {
    require_once __DIR__ . '/../deploy/demo.php';
    reset_demo_if_due('buka_koneksi', $demo_reset_minutes);
}

$koneksi = buka_koneksi();

if (function_exists('segarkan_sesi')) {
    segarkan_sesi($koneksi);
}
