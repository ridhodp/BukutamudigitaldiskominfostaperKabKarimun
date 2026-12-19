<?php
// Reset manual dari command line: php deploy/reset_demo.php
require __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/demo.php';

reset_demo_database($koneksi);
touch(__DIR__ . '/.last_reset');
echo "Database demo direset " . date('c') . "\n";
