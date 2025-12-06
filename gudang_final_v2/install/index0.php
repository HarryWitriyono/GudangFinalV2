<?php
session_start();

// -----------------------------------------------------
// Helper: redirect ke step tertentu
// -----------------------------------------------------
function go_to_step($step)
{
    header("Location: index.php?step={$step}");
    exit;
}

// -----------------------------------------------------
// Cek jika aplikasi sudah terinstall (sederhana)
// -----------------------------------------------------
$configPath = __DIR__ . '/../app/config/config.php';
if (!file_exists($configPath)) {
    die("<h3 style='color:red'>File config.php tidak ditemukan. Pastikan struktur aplikasi sudah benar.</h3>");
}

require_once $configPath;

// Jika DB_HOST sudah diisi dan DB_NAME bukan default, kita anggap sudah terinstall
if (defined('DB_HOST') && DB_HOST !== '' && isset($_GET['step']) && $_GET['step'] != 'finish') {
    // Tetap izinkan akses ke halaman finish jika ingin
}

// -----------------------------------------------------
// Layout sederhana (Bootstrap)
// -----------------------------------------------------
function render_header($title = 'Installer Gudang Final v2')
{
    ?>
    <!doctype html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <title><?= htmlspecialchars($title); ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    </head>
    <body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <strong>Installer Gudang Final v2</strong>
                    </div>
                    <div class="card-body">
    <?php
}

function render_footer()
{
    ?>
                    </div>
                    <div class="card-footer text-muted small text-center">
                        &copy; <?= date('Y'); ?> Gudang Final v2
                    </div>
                </div>
            </div>
        </div>
    </div>
    </body>
    </html>
    <?php
}

// -----------------------------------------------------
// STEP SWITCH
// -----------------------------------------------------
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
if ($step < 1 || $step > 4) {
    $step = 1;
}

// -----------------------------------------------------
// STEP 1: WELCOME
// -----------------------------------------------------
if ($step === 1) {
    render_header('Installer - Step 1');

    ?>
    <h4 class="mb-3">Selamat Datang di Installer Gudang Final v2</h4>
    <p>Wizard ini akan membantu Anda:</p>
    <ol>
        <li>Memeriksa kebutuhan server (PHP, ekstensi, permission)</li>
        <li>Konfigurasi koneksi database</li>
        <li>Membuat tabel yang dibutuhkan</li>
        <li>Membuat akun Superadmin pertama</li>
    </ol>
    <p class="text-muted">
        Pastikan Anda sudah membuat database kosong di MySQL (misalnya: <code>gudang_final_v2</code>).
    </p>
    <form method="post" action="index.php?step=2">
        <button type="submit" class="btn btn-dark">Mulai Instalasi</button>
    </form>
    <?php

    render_footer();
    exit;
}

// -----------------------------------------------------
// STEP 2: CEK SERVER REQUIREMENTS
// -----------------------------------------------------
if ($step === 2) {
    render_header('Installer - Step 2');

    $errors = [];
    $warnings = [];

    // Cek versi PHP
    if (version_compare(PHP_VERSION, '7.4.0', '<')) {
        $errors[] = 'PHP minimal versi 7.4 diperlukan. Versi saat ini: ' . PHP_VERSION;
    }

    // Cek ekstensi
    $requiredExtensions = ['pdo', 'pdo_mysql'];
    foreach ($requiredExtensions as $ext) {
        if (!extension_loaded($ext)) {
            $errors[] = "Ekstensi PHP <code>{$ext}</code> harus aktif.";
        }
    }

    // Cek permission config.php (boleh ditulis ulang)
    $configWritable = is_writable($configPath);
    if (!$configWritable) {
        $warnings[] = 'File <code>app/config/config.php</code> tidak dapat ditulis. '
            . 'Installer akan menampilkan isi konfigurasi yang harus Anda salin manual.';
    }

    ?>
    <h4 class="mb-3">Step 2: Pemeriksaan Server</h4>

    <h6>Hasil Pemeriksaan:</h6>
    <ul class="list-group mb-3">
        <li class="list-group-item">
            PHP Version (<?= htmlspecialchars(PHP_VERSION); ?>):
            <?php if (empty($errors) || version_compare(PHP_VERSION, '7.4.0', '>=')): ?>
                <span class="badge bg-success ms-2">OK</span>
            <?php else: ?>
                <span class="badge bg-danger ms-2">Terlalu Rendah</span>
            <?php endif; ?>
        </li>
        <?php foreach ($requiredExtensions as $ext): ?>
            <li class="list-group-item">
                Ekstensi <?= htmlspecialchars($ext); ?>:
                <?php if (extension_loaded($ext)): ?>
                    <span class="badge bg-success ms-2">Terpasang</span>
                <?php else: ?>
                    <span class="badge bg-danger ms-2">Tidak Terpasang</span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
        <li class="list-group-item">
            Permission config.php (write):
            <?php if ($configWritable): ?>
                <span class="badge bg-success ms-2">Bisa ditulis</span>
            <?php else: ?>
                <span class="badge bg-warning ms-2">Tidak bisa ditulis (peringatan)</span>
            <?php endif; ?>
        </li>
    </ul>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Beberapa syarat belum terpenuhi:</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= $e; ?></li>
                <?php endforeach; ?>
            </ul>
            <hr>
            Perbaiki masalah di atas lalu refresh halaman ini.
        </div>
        <a href="index.php?step=1" class="btn btn-secondary">Kembali</a>
    <?php else: ?>
        <?php if (!empty($warnings)): ?>
            <div class="alert alert-warning">
                <?php foreach ($warnings as $w): ?>
                    <p class="mb-1"><?= $w; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <p class="text-muted">Server memenuhi syarat minimal. Lanjut ke konfigurasi database.</p>
        <div class="d-flex justify-content-between">
            <a href="index.php?step=1" class="btn btn-secondary">Kembali</a>
            <form method="post" action="index.php?step=3">
                <button type="submit" class="btn btn-dark">Lanjutkan</button>
            </form>
        </div>
    <?php
    endif;

    render_footer();
    exit;
}

// -----------------------------------------------------
// STEP 3: KONFIGURASI DATABASE
// -----------------------------------------------------
if ($step === 3) {
    render_header('Installer - Step 3');

    $error = '';
    $db_host = $_POST['db_host'] ?? ($_SESSION['install_db']['host'] ?? 'localhost');
    $db_name = $_POST['db_name'] ?? ($_SESSION['install_db']['name'] ?? 'gudang_final_v2');
    $db_user = $_POST['db_user'] ?? ($_SESSION['install_db']['user'] ?? 'root');
    $db_pass = $_POST['db_pass'] ?? ($_SESSION['install_db']['pass'] ?? '');
    $base_url = $_POST['base_url'] ?? ($_SESSION['install_app']['base_url'] ?? 'http://localhost/gudang_final_v2');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_db'])) {
        // Coba koneksi
        try {
            $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
            $pdo = new PDO($dsn, $db_user, $db_pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            // Sukses
            $_SESSION['install_db'] = [
                'host' => $db_host,
                'name' => $db_name,
                'user' => $db_user,
                'pass' => $db_pass,
            ];
            $_SESSION['install_app'] = [
                'base_url' => $base_url,
            ];
            $ok = true;
        } catch (Exception $e) {
            $error = 'Gagal konek ke database: ' . htmlspecialchars($e->getMessage());
            $ok = false;
        }
    } else {
        $ok = isset($_SESSION['install_db']);
    }

    ?>
    <h4 class="mb-3">Step 3: Konfigurasi Database</h4>
    <form method="post" action="index.php?step=3">
        <div class="mb-3">
            <label class="form-label">Database Host</label>
            <input type="text" name="db_host" class="form-control" value="<?= htmlspecialchars($db_host); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Database</label>
            <input type="text" name="db_name" class="form-control" value="<?= htmlspecialchars($db_name); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username Database</label>
            <input type="text" name="db_user" class="form-control" value="<?= htmlspecialchars($db_user); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password Database</label>
            <input type="password" name="db_pass" class="form-control" value="<?= htmlspecialchars($db_pass); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Base URL Aplikasi</label>
            <input type="text" name="base_url" class="form-control" value="<?= htmlspecialchars($base_url); ?>" required>
            <div class="form-text">Contoh: <code>http://localhost/gudang_final_v2</code> (tanpa slash di akhir).</div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error; ?></div>
        <?php elseif ($ok): ?>
            <div class="alert alert-success">
                Koneksi database tersimpan di sesi. Anda dapat melanjutkan ke pembuatan tabel dan akun admin.
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Klik "Tes & Simpan Koneksi" untuk mencoba konek ke database.
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between">
            <a href="index.php?step=2" class="btn btn-secondary">Kembali</a>
            <div>
                <button type="submit" name="test_db" value="1" class="btn btn-outline-primary">Tes &amp; Simpan Koneksi</button>
                <?php if ($ok): ?>
                    <a href="index.php?step=4" class="btn btn-dark ms-1">Lanjutkan</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
    <?php

    render_footer();
    exit;
}

// -----------------------------------------------------
// STEP 4: BUAT TABEL & SUPERADMIN
// -----------------------------------------------------
if ($step === 4) {
    render_header('Installer - Step 4');

    if (empty($_SESSION['install_db']) || empty($_SESSION['install_app'])) {
        echo '<div class="alert alert-danger">Konfigurasi database belum disimpan. Kembali ke Step 3.</div>';
        echo '<a href="index.php?step=3" class="btn btn-secondary">Kembali</a>';
        render_footer();
        exit;
    }

    $dbConf = $_SESSION['install_db'];
    $appConf = $_SESSION['install_app'];

    $error = '';
    $success = false;
    $configWritable = is_writable($configPath);

    $admin_name = $_POST['admin_name'] ?? 'Super Admin';
    $admin_email = $_POST['admin_email'] ?? 'superadmin@example.com';
    $admin_pass = $_POST['admin_pass'] ?? 'superadmin123';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_install'])) {
        try {
            // 1. Tulis config.php (atau siapkan konten)
            $configContent = "<?php\n"
                . "define('APP_NAME', 'Gudang Final v2');\n"
                . "define('BASE_URL', '" . addslashes($appConf['base_url']) . "');\n\n"
                . "define('DB_HOST', '" . addslashes($dbConf['host']) . "');\n"
                . "define('DB_NAME', '" . addslashes($dbConf['name']) . "');\n"
                . "define('DB_USER', '" . addslashes($dbConf['user']) . "');\n"
                . "define('DB_PASS', '" . addslashes($dbConf['pass']) . "');\n\n"
                . "error_reporting(E_ALL);\n"
                . "ini_set('display_errors', 1);\n";

            $configWritten = false;
            if ($configWritable) {
                if (file_put_contents($configPath, $configContent) !== false) {
                    $configWritten = true;
                }
            }

            // 2. Koneksi DB
            $dsn = "mysql:host={$dbConf['host']};dbname={$dbConf['name']};charset=utf8mb4";
            $pdo = new PDO($dsn, $dbConf['user'], $dbConf['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            // 3. Buat tabel-tabel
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
                    CONSTRAINT fk_transaksi_barang FOREIGN KEY (barang_id) 
                        REFERENCES barang(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ";

            $pdo->exec($sqlUsers);
            $pdo->exec($sqlBarang);
            $pdo->exec($sqlTransaksi);

            // 4. Buat admin jika belum ada
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $admin_email]);
            $exists = $stmt->fetch();

            if (!$exists) {
                $hashed = password_hash($admin_pass, PASSWORD_BCRYPT);
                $insert = $pdo->prepare("
                    INSERT INTO users (name, email, password, role)
                    VALUES (:name, :email, :password, 'admin')
                ");
                $insert->execute([
                    'name'     => $admin_name,
                    'email'    => $admin_email,
                    'password' => $hashed,
                ]);
            }

            $success = true;

            // Simpan configContent di session jika tidak bisa ditulis
            if (!$configWritten) {
                $_SESSION['install_config_content'] = $configContent;
            }

        } catch (Exception $e) {
            $error = 'Terjadi kesalahan saat membuat tabel/admin: ' . htmlspecialchars($e->getMessage());
        }
    }

    ?>
    <h4 class="mb-3">Step 4: Buat Tabel & Akun Superadmin</h4>
    <p>Masukkan data akun Superadmin pertama. Anda dapat mengubah ini nanti di dalam aplikasi.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <strong>Instalasi berhasil!</strong><br>
            Tabel database telah dibuat dan akun Superadmin telah disiapkan.
        </div>

        <?php if (!$configWritable && isset($_SESSION['install_config_content'])): ?>
            <div class="alert alert-warning">
                File <code>app/config/config.php</code> tidak bisa ditulis otomatis.<br>
                Silakan salin isi berikut ke dalam file tersebut secara manual:
            </div>
            <pre class="bg-light p-2 border small" style="max-height:300px; overflow:auto;"><?= htmlspecialchars($_SESSION['install_config_content']); ?></pre>
        <?php endif; ?>

        <a href="../index.php?url=auth/login" class="btn btn-dark">Masuk ke Aplikasi</a>
        <p class="mt-3 text-muted small">
            Demi keamanan, hapus folder <code>install/</code> setelah instalasi selesai.
        </p>
    <?php else: ?>

        <form method="post" action="index.php?step=4">
            <div class="mb-3">
                <label class="form-label">Nama Superadmin</label>
                <input type="text" name="admin_name" class="form-control" value="<?= htmlspecialchars($admin_name); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Superadmin</label>
                <input type="email" name="admin_email" class="form-control" value="<?= htmlspecialchars($admin_email); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password Superadmin</label>
                <input type="text" name="admin_pass" class="form-control" value="<?= htmlspecialchars($admin_pass); ?>" required>
                <div class="form-text">Catat password ini. Anda dapat mengubahnya setelah login.</div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php?step=3" class="btn btn-secondary">Kembali</a>
                <button type="submit" name="do_install" value="1" class="btn btn-dark">Jalankan Instalasi</button>
            </div>
        </form>

    <?php endif; ?>

    <?php

    render_footer();
    exit;
}
