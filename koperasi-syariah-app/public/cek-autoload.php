<?php
/*
 * SKRIP DIAGNOSA + RESET AUTOLOAD - HAPUS SETELAH SELESAI.
 * Akses: https://app.ks-adzzikra.id/cek-autoload.php?key=kopsyah2026
 * Memastikan kelas baru terbaca autoloader server + reset OPcache.
 */

if (($_GET['key'] ?? '') !== 'kopsyah2026') {
    http_response_code(403);
    exit('Kunci salah.');
}

header('Content-Type: text/plain; charset=utf-8');

// 1) Reset OPcache supaya autoload_classmap.php terbaru terbaca.
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "OPcache: direset.\n";
} else {
    echo "OPcache: tidak aktif (tidak perlu reset).\n";
}

// 2) Muat autoloader Composer.
require __DIR__ . '/../vendor/autoload.php';

// 3) Cek isi classmap untuk kelas-kelas baru.
$classmap = require __DIR__ . '/../vendor/composer/autoload_classmap.php';
$cek = [
    'App\\Http\\Controllers\\AkuntansiController',
    'App\\Models\\Akun',
    'App\\Models\\Jurnal',
    'App\\Exports\\PembiayaanExport',
    'Database\\Seeders\\AkunSeeder',
];

echo "\n== Terdaftar di autoload_classmap.php? ==\n";
foreach ($cek as $kelas) {
    $adaDiMap = array_key_exists($kelas, $classmap);
    $bisaLoad = class_exists($kelas);
    echo sprintf(
        "%-45s | classmap: %-5s | class_exists: %-5s\n",
        $kelas,
        $adaDiMap ? 'YA' : 'TIDAK',
        $bisaLoad ? 'YA' : 'TIDAK'
    );
}

echo "\nJika ada yang 'TIDAK', berarti vendor/composer/autoload_classmap.php di server belum berisi entri itu.\n";
echo "Selesai. HAPUS file public/cek-autoload.php ini setelah dipakai.\n";
