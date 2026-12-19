<?php
require_once __DIR__ . '/../vendor/autoload.php';

// Lokal: baca file .env. Di server (mis. Railway) variabel diambil dari environment.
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

$koneksi = mysqli_connect(
    env_value(['DB_HOST', 'MYSQLHOST'], 'localhost'),
    env_value(['DB_USER', 'MYSQLUSER'], 'root'),
    env_value(['DB_PASS', 'MYSQLPASSWORD']),
    env_value(['DB_NAME', 'MYSQLDATABASE'], 'bukutamu'),
    (int) env_value(['DB_PORT', 'MYSQLPORT'], 3306)
) or die("Tidak bisa terhubung ke database");
