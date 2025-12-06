<?php
/**
 * Bagian 3/6 — Installer Gudang Final v2
 * Berisi:
 * - Step 3: Konfigurasi Database
 * - Tes koneksi database
 * - Auto-create database (jika localhost)
 * - Penyimpanan config ke SESSION
 */

if ($step === 3) {

    render_header("Installer - Step 3");

    global $env;

    // Default values
    $db_host  = $_POST['db_host'] ?? ($_SESSION['install_db']['host'] ?? ($env === 'local' ? 'localhost' : 'localhost'));
    $db_name  = $_POST['db_name'] ?? ($_SESSION['install_db']['name'] ?? 'gudang_final_v2');
    $db_user  = $_POST['db_user'] ?? ($_SESSION['install_db']['user'] ?? ($env === 'local' ? 'root' : ''));
    $db_pass  = $_POST['db_pass'] ?? ($_SESSION['install_db']['pass'] ?? '');
    $base_url = $_POST['base_url'] ?? ($_SESSION['install_app']['base_url'] ?? BASE_URL);

    // Apakah user mencentang opsi "buat database otomatis"
    $auto_db  = isset($_POST['auto_db']) ? true : false;

    $error_message = '';
    $success = isset($_SESSION['install_db']);

    // -----------------------------------------------------
    // Jika user klik tombol "Tes & Simpan Koneksi"
    // -----------------------------------------------------
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_db'])) {

        try {
            // Jika checkbox auto-create DB dicentang → jalankan CREATE DATABASE
            if ($auto_db) {
                $dsnRoot = "mysql:host={$db_host};charset=utf8mb4";
                $pdoRoot = new PDO($dsnRoot, $db_user, $db_pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ]);
                $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            }

            // Coba konek ke database
            $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
            $pdo = new PDO($dsn, $db_user, $db_pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            // Jika sukses → Simpan ke SESSION
            $_SESSION['install_db'] = [
                'host' => $db_host,
                'name' => $db_name,
                'user' => $db_user,
                'pass' => $db_pass,
            ];
            $_SESSION['install_app'] = [
                'base_url' => $base_url,
            ];

            $success = true;

        } catch (Exception $e) {
            $error_message = "Gagal konek ke database: " . htmlspecialchars($e->getMessage());
            $success = false;
        }
    }

    ?>

    <h4 class="mb-3">Step 3: Konfigurasi Database</h4>

    <?php if ($env === 'infinityfree'): ?>
        <div class="alert alert-info small">
            <strong>Petunjuk InfinityFree:</strong><br>
            - Host biasanya <code>sqlXXX.infinityfree.com</code><br>
            - Nama DB dan User memiliki prefix <code>epiz_XXXXX_</code><br>
            - Password dibuat dari panel hosting
        </div>
    <?php elseif ($env === 'local'): ?>
        <div class="alert alert-info small">
            <strong>Petunjuk Localhost/XAMPP:</strong><br>
            Host: <code>localhost</code>, User: <code>root</code>, Password: kosong.<br>
            Anda dapat centang "Buat Database Otomatis".
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?step=3<?= $debug ? '&debug=1' : ''; ?>">

        <div class="mb-3">
            <label class="form-label">Database Host</label>
            <input type="text" name="db_host" class="form-control" value="<?= htmlspecialchars($db_host); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Database</label>
            <input type="text" name="db_name" class="form-control" value="<?= htmlspecialchars($db_name); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">User Database</label>
            <input type="text" name="db_user" class="form-control" value="<?= htmlspecialchars($db_user); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password Database</label>
            <input type="password" name="db_pass" class="form-control" value="<?= htmlspecialchars($db_pass); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Base URL Aplikasi</label>
            <input type="text" name="base_url" class="form-control" value="<?= htmlspecialchars($base_url); ?>" required>
            <small class="form-text text-muted">Contoh: <code>http://localhost/gudang_final_v2</code></small>
        </div>

        <?php if ($env === 'local'): ?>
            <div class="form-check mb-3">
                <input type="checkbox" name="auto_db" class="form-check-input" id="auto_db"
                    <?= $auto_db ? 'checked' : ''; ?>>
                <label class="form-check-label small" for="auto_db">
                    Coba <strong>buat database otomatis</strong> jika belum ada (khusus localhost/root).
                </label>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-danger small"><?= $error_message; ?></div>
        <?php elseif ($success): ?>
            <div class="alert alert-success small">
                Koneksi database berhasil dan telah disimpan.
            </div>
        <?php else: ?>
            <div class="alert alert-info small">
                Setelah mengisi form, klik “Tes & Simpan Koneksi”.
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between">
            <a href="index.php?step=2<?= $debug ? '&debug=1' : ''; ?>" class="btn btn-secondary">← Kembali</a>

            <div>
                <button name="test_db" value="1" class="btn btn-outline-primary">
                    Tes & Simpan Koneksi
                </button>

                <?php if ($success): ?>
                    <a href="index.php?step=4<?= $debug ? '&debug=1' : ''; ?>" class="btn btn-dark ms-2">
                        Lanjut →
                    </a>
                <?php endif; ?>
            </div>
        </div>

    </form>

    <?php
    render_footer();
    exit;
}
