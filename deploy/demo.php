<?php
// Fungsi untuk mode demo online: membuat ulang database dari deploy/demo_database.sql
// (berisi data contoh fiktif saja).

const DEMO_TABLES = ['tb_tamu', 'user', 'tb_menu', 'tb_konten_website', 'tb_layanan', 'tb_galeri'];

function reset_demo_database(mysqli $db): void
{
    $sql = 'SET FOREIGN_KEY_CHECKS = 0; DROP TABLE IF EXISTS `' . implode('`, `', DEMO_TABLES) . '`; SET FOREIGN_KEY_CHECKS = 1;'
        . "\n" . file_get_contents(__DIR__ . '/demo_database.sql');

    if (!mysqli_multi_query($db, $sql)) {
        throw new RuntimeException('Reset demo gagal: ' . mysqli_error($db));
    }
    do {
        if ($result = mysqli_store_result($db)) {
            mysqli_free_result($result);
        }
    } while (mysqli_more_results($db) && mysqli_next_result($db));
    if (mysqli_errno($db)) {
        throw new RuntimeException('Reset demo gagal: ' . mysqli_error($db));
    }
}

/**
 * Reset database bila reset terakhir sudah lebih lama dari $minutes menit.
 * Dipanggil di tiap request (hosting gratis tidak punya cron); hanya satu request yang mereset.
 */
function reset_demo_if_due(callable $connect, int $minutes): void
{
    $stamp = __DIR__ . '/.last_reset';
    if (is_file($stamp) && time() - filemtime($stamp) < $minutes * 60) {
        return;
    }
    $lock = fopen(__DIR__ . '/.reset_lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
        return; // request lain sedang mereset
    }
    try {
        clearstatcache(true, $stamp);
        if (!is_file($stamp) || time() - filemtime($stamp) >= $minutes * 60) {
            $db = $connect();
            reset_demo_database($db);
            mysqli_close($db);
            touch($stamp);
        }
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}
