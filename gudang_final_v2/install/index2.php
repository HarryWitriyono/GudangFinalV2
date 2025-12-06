<?php
/**
 * Bagian 2/6 — Installer Gudang Final v2
 * Berisi:
 * - Routing awal
 * - Step 1: Welcome
 * - Step 2: Cek Server
 */

// Tentukan step
$step = isset($_GET['step']) ? intval($_GET['step']) : 1;
if ($step < 1 || $step > 4) {
    $step = 1;
}

// -----------------------------------------------------
// STEP 1 — WELCOME
// -----------------------------------------------------
if ($step === 1) {

    render_header("Installer - Step 1");

    ?>
    <h4 class="mb-3">Step 1: Selamat Datang</h4>

    <p>Installer ini akan membantu Anda mengkonfigurasi <strong>Gudang Final v2</strong> secara otomatis:</p>

    <ol>
        <li>Cek kebutuhan server (PHP, ekstensi, permission)</li>
        <li>Konfigurasi koneksi database</li>
        <li>Pembuatan tabel & Superadmin</li>
    </ol>

    <?php if ($env === 'local'): ?>
        <div class="alert alert-info small">
            <strong>Lingkungan Terdeteksi: Localhost</strong><br>
            Anda dapat menggunakan user <code>root</code> tanpa password dan database otomatis.
        </div>
    <?php elseif ($env === 'infinityfree'): ?>
        <div class="alert alert-warning small">
            <strong>Lingkungan Terdeteksi: InfinityFree</strong><br>
            Pastikan Anda membuat database terlebih dahulu melalui menu MySQL Databases.
        </div>
    <?php else: ?>
        <div class="alert alert-secondary small">
            Installer berjalan pada lingkungan hosting/VPS.
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?step=2<?= $debug ? '&debug=1' : ''; ?>">
        <button type="submit" class="btn btn-dark">
            Mulai Cek Server →
        </button>
    </form>

    <?php
    render_footer();
    exit;
}

// -----------------------------------------------------
// STEP 2 — CEK SERVER REQUIREMENTS
// -----------------------------------------------------
if ($step === 2) {

    render_header("Installer - Step 2");

    $errors = [];
    $warnings = [];

    // Cek versi PHP
    if (version_compare(PHP_VERSION, '7.4.0', '<')) {
        $errors[] = "Versi PHP minimal 7.4. Saat ini: " . PHP_VERSION;
    }

    // Ekstensi wajib
    $required = ['pdo', 'pdo_mysql'];
    // Ekstensi opsional
    $optional = ['openssl', 'mbstring'];

    foreach ($required as $ext) {
        if (!extension_loaded($ext)) {
            $errors[] = "Ekstensi wajib <code>{$ext}</code> tidak aktif.";
        }
    }

    foreach ($optional as $ext) {
        if (!extension_loaded($ext)) {
            $warnings[] = "Ekstensi opsional <code>{$ext}</code> belum aktif.";
        }
    }

    // Permission config.php
    global $configPath;
    $configWritable = is_writable($configPath);

    ?>
    <h4 class="mb-3">Step 2: Pemeriksaan Server</h4>

    <ul class="list-group small mb-3">
        <li class="list-group-item d-flex justify-content-between">
            PHP Version (<?= PHP_VERSION ?>)
            <span class="badge <?= version_compare(PHP_VERSION,'7.4','>=') ? 'bg-success' : 'bg-danger' ?>">
                <?= version_compare(PHP_VERSION,'7.4','>=') ? 'OK' : 'Rendah' ?>
            </span>
        </li>

        <?php foreach ($required as $ext): ?>
            <li class="list-group-item d-flex justify-content-between">
                Ekstensi <?= $ext ?>
                <span class="badge <?= extension_loaded($ext) ? 'bg-success' : 'bg-danger' ?>">
                    <?= extension_loaded($ext) ? 'Terpasang' : 'Tidak' ?>
                </span>
            </li>
        <?php endforeach; ?>

        <?php foreach ($optional as $ext): ?>
            <li class="list-group-item d-flex justify-content-between">
                Opsional <?= $ext ?>
                <span class="badge <?= extension_loaded($ext) ? 'bg-success' : 'bg-warning text-dark' ?>">
                    <?= extension_loaded($ext) ? 'Ada' : 'Tidak Ada' ?>
                </span>
            </li>
        <?php endforeach; ?>

        <li class="list-group-item d-flex justify-content-between">
            Izin file config.php (write)
            <span class="badge <?= $configWritable ? 'bg-success' : 'bg-warning text-dark' ?>">
                <?= $configWritable ? 'Dapat Ditulis' : 'Tidak Bisa Ditulis' ?>
            </span>
        </li>
    </ul>

    <?php if ($errors): ?>
        <div class="alert alert-danger small">
            <strong>Beberapa syarat belum terpenuhi:</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <a href="index.php?step=1<?= $debug ? '&debug=1' : '' ?>" class="btn btn-secondary">
            ← Kembali
        </a>

    <?php else: ?>

        <?php if ($warnings): ?>
            <div class="alert alert-warning small">
                <?php foreach ($warnings as $w): ?>
                    <p class="mb-0"><?= $w ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <p class="small text-muted">Server memenuhi syarat minimal untuk menjalankan aplikasi.</p>

        <div class="d-flex justify-content-between">
            <a href="index.php?step=1<?= $debug ? '&debug=1' : '' ?>" class="btn btn-secondary">
                ← Kembali
            </a>

            <form method="post" action="index.php?step=3<?= $debug ? '&debug=1' : '' ?>">
                <button type="submit" class="btn btn-dark">
                    Lanjut → Konfigurasi Database
                </button>
            </form>
        </div>

    <?php endif; ?>

    <?php
    render_footer();
    exit;
}
