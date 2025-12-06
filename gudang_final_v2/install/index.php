<?php
/**
 * ============================================================
 *  INSTALLER UTAMA — GUDANG FINAL v2
 * ============================================================
 * File ini TIDAK berisi logika instalasi panjang.
 * Tugasnya hanya:
 *    1. Memanggil seluruh bagian (index1–index6)
 *    2. Menggabungkan semua proses menjadi satu installer lengkap
 *
 * Semua logika inti instalasi sudah dipisah ke:
 *    index1.php
 *    index2.php
 *    index3.php
 *    index4.php
 *    index5.php
 *    index6.php
 *
 * Dengan cara ini:
 * - File tidak terlalu panjang
 * - Mudah diperbaiki per bagian
 * - Aman untuk sistem upload/chat AI
 */

$parts = [
    "index1.php",
    "index2.php",
    "index3.php",
    "index4.php",
    "index5.php",
    "index6.php",
];

foreach ($parts as $file) {

    $path = __DIR__ . "/" . $file;

    if (!file_exists($path)) {
        die("<h3 style='color:red'>File installer tidak lengkap: <code>{$file}</code> tidak ditemukan.</h3>");
    }

    require_once $path;
}

