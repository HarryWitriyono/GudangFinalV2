<?php
/**
 * Bagian 4/6 — Installer Gudang Final v2
 * Berisi:
 * - Step 4: Pembuatan Tabel
 * - Pembuatan akun Superadmin
 * - Generate config.php
 */

if ($step === 4) {

    render_header("Installer - Step 4");

    if (empty($_SESSION['install_db']) || empty($_SESSION['install_app'])) {
        echo '<div class="alert alert-danger">Konfigurasi database belum lengkap. Kembali ke Step 3.</div>';
        echo '<a href="index.php?step=3" class="btn btn-secondary">← Kembali</a>';
        render_footer();
        exit;
    }

    $dbConf  = $_SESSION['install_db'];
    $appConf = $_SESSION['install_app'];

    $error   = '';
    $success = false;

    // Data superadmin default
    $admin_name  = $_POST['admin_name'] ?? 'Super Admin';
    $admin_email = $_POST['admin_email'] ?? 'superadmin@example.com';
    $admin_pass  = $_POST['admin_pass'] ?? 'superadmin123';

    // Periksa permission config.php
    global $configPath;
    $configWritable = is_writable($configPath);

    // Jika user klik tombol "Install"
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_install'])) {

        try {

            // ----------------------------------------
            // 1. Generate isi config.php
            // ----------------------------------------
            $configContent =
"<?php
define('APP_NAME', 'Gudang Final v2');
define('BASE_URL', '" . addslashes($appConf['base_url']) . "');

// Database
define('DB_HOST', '" . addslashes($dbConf['host']) . "');
define('DB_NAME', '" . addslashes($dbConf['name']) . "');
define('DB_USER', '" . addslashes($dbConf['user']) . "');
define('DB_PASS', '" . addslashes($dbConf['pass']) . "');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
";

            $configWritten = false;

            if ($configWritable) {
                if (file_put_contents($configPath, $configContent) !== false) {
                    $configWritten = true;
                }
            } else {
                $_SESSION['install_config_manual'] = $configContent;
            }

            // ----------------------------------------
            // 2. Koneksi ke database
            // ----------------------------------------
            $dsn = "mysql:host={$dbConf['host']};dbname={$dbConf['name']};charset=utf8mb4";
            $pdo = new PDO($dsn, $dbConf['user'], $dbConf['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            // ----------------------------------------
            // 3. Buat tabel users, barang, transaksi
            // ----------------------------------------
            $sqlUsers = "
                CREATE TABLE IF NOT EXISTS users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ";

            $sqlBarang = "
                CREATE TABLE IF NOT EXISTS barang (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    kode VARCHAR(50) NOT NULL UNIQUE,
                    nama VARCHAR(150) NOT NULL,
                    stok INT NOT NULL DEFAULT 0,
                    satuan VARCHAR(50) DEFAULT '',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ";

            $sqlTransaksi = "
                CREATE TABLE IF NOT EXISTS transaksi (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    barang_id INT NOT NULL,
                    jenis ENUM('masuk','keluar') NOT NULL,
                    jumlah INT NOT NULL,
                    keterangan VARCHAR(255) DEFAULT '',
                    tanggal DATE NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ";

            $pdo->exec($sqlUsers);
            $pdo->exec($sqlBarang);
            $pdo->exec($sqlTransaksi);

            // ----------------------------------------
            // 4. Buat Superadmin jika belum ada
            // ----------------------------------------
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $admin_email]);

            if (!$stmt->fetch()) {
                $hashed = password_hash($admin_pass, PASSWORD_BCRYPT);

                $ins = $pdo->prepare("
                    INSERT INTO users (name, email, password, role)
                    VALUES (:name, :email, :password, 'admin')
                ");
                $ins->execute([
                    'name'     => $admin_name,
                    'email'    => $admin_email,
                    'password' => $hashed,
                ]);
            }

            $success = true;

        } catch (Exception $e) {
            $error = "Terjadi error: " . htmlspecialchars($e->getMessage());
        }

    }

    ?>

    <h4 class="mb-3">Step 4: Pembuatan Tabel & Superadmin</h4>

    <?php if ($error): ?>

        <div class="alert alert-danger small"><?= $error ?></div>

    <?php elseif ($success): ?>

        <div class="alert alert-success">
            <strong>Instalasi berhasil!</strong><br>
            Semua tabel telah dibuat dan Superadmin telah disiapkan.
        </div>

        <?php if (!$configWritable): ?>
            <div class="alert alert-warning small">
                File <code>config.php</code> tidak dapat ditulis otomatis.<br>
                Silakan salin isi berikut secara manual:
            </div>

            <pre class="bg-light p-2 border small" style="max-height:300px; overflow:auto;">
<?= htmlspecialchars($_SESSION['install_config_manual'] ?? '') ?>
            </pre>
        <?php endif; ?>

        <a href="../index.php?url=auth/login" class="btn btn-dark mt-2">
            Masuk ke Aplikasi →
        </a>

        <p class="small mt-3 text-muted">
            Demi keamanan, hapus folder <code>/install</code> setelah instalasi selesai.
        </p>

    <?php else: ?>

        <p class="small">Isi data Superadmin untuk membuat akun administrator pertama.</p>

        <form method="post" action="index.php?step=4<?= $debug ? '&debug=1' : ''; ?>">

            <div class="mb-3">
                <label class="form-label">Nama Superadmin</label>
                <input type="text" name="admin_name" class="form-control"
                       value="<?= htmlspecialchars($admin_name); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Superadmin</label>
                <input type="email" name="admin_email" class="form-control"
                       value="<?= htmlspecialchars($admin_email); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password Superadmin</label>
                <input type="text" name="admin_pass" class="form-control"
                       value="<?= htmlspecialchars($admin_pass); ?>" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php?step=3<?= $debug ? '&debug=1' : ''; ?>" class="btn btn-secondary">← Kembali</a>
                <button type="submit" name="do_install" value="1" class="btn btn-dark">Jalankan Instalasi</button>
            </div>

        </form>

    <?php endif; ?>

    <?php
    render_footer();
    exit;
}
