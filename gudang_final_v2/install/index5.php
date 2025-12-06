<?php
/**
 * Bagian 5/6 — Installer Gudang Final v2
 * Berisi:
 * - Integrasi keseluruhan routing
 * - Fallback jika step tidak valid
 * - Menutup alur step sebelum bagian final (index6.php)
 */


// -----------------------------------------------------
// Jika step tidak dikenali → fallback ke Step 1
// -----------------------------------------------------
if (!in_array($step, [1,2,3,4])) {

    render_header("Installer");

    ?>
    <h4 class="mb-3">Installer Gudang Final v2</h4>
    <div class="alert alert-warning">
        Step instalasi tidak valid. Mengembalikan ke Langkah Awal.
    </div>

    <a href="index.php?step=1<?= $debug ? '&debug=1' : ''; ?>" class="btn btn-dark">
        Mulai Instalasi →
    </a>

    <?php

    render_footer();
    exit;
}

// -----------------------------------------------------
// Jika script mencapai bagian ini, berarti:
// Step sudah ditangani oleh index2.php, index3.php, atau index4.php.
// index6.php akan menangani *penutupan file utama* index.php
// -----------------------------------------------------

// Tidak ada output tambahan di bagian 5.
// File ini berfungsi sebagai bagian penghubung logika.
