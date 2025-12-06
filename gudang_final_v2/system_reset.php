<?php
/**
 * =============================================================
 * SYSTEM RESET – GUDANG FINAL v2
 * =============================================================
 *
 * Fitur:
 * - Hanya admin yang boleh akses
 * - Reset Data (barang + transaksi)
 * - Reset Penuh (hapus seluruh user + data, buat superadmin baru)
 * - CSRF token
 * - Tampilan Bootstrap
 */

session_start();

// Path aplikasi
$appRoot = __DIR__;

// Load config + core
require_once $appRoot . "/app/config/config.php";
require_once $appRoot . "/app/core/Database.php";
require_once $appRoot . "/app/core/Auth.php";
require_once $appRoot . "/app/core/Security.php";

// Pastikan user adalah admin
Auth::requireRole(['admin']);

$db = Database::getInstance()->getConnection();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // Cek token CSRF untuk keamanan
        Security::verifyCsrf($_POST['csrf_token'] ?? '');

        $mode = $_POST['mode'] ?? 'data_only';

        if ($mode === 'data_only') {

            // ------------------------------
            // RESET DATA SAJA
            // ------------------------------
            $db->exec("DELETE FROM transaksi");
            $db->exec("DELETE FROM barang");

            $success = "Berhasil menghapus semua data barang dan transaksi.";

        } elseif ($mode === 'full_reset') {

            // ------------------------------
            // RESET LENGKAP SISTEM
            // ------------------------------
            $db->exec("SET FOREIGN_KEY_CHECKS=0");
            $db->exec("TRUNCATE TABLE transaksi");
            $db->exec("TRUNCATE TABLE barang");
            $db->exec("TRUNCATE TABLE users");
            $db->exec("SET FOREIGN_KEY_CHECKS=1");

            // Ambil data superadmin baru
            $admin_name  = trim($_POST['admin_name'] ?? 'Super Admin');
            $admin_email = trim($_POST['admin_email'] ?? 'superadmin@example.com');
            $admin_pass  = $_POST['admin_pass'] ?? 'superadmin123';

            $hashed = password_hash($admin_pass, PASSWORD_BCRYPT);

            $stmt = $db->prepare("
                INSERT INTO users (name, email, password, role)
                VALUES (:n, :e, :p, 'admin')
            ");
            $stmt->execute([
                'n' => $admin_name,
                'e' => $admin_email,
                'p' => $hashed,
            ]);

            $success = "Sistem berhasil di-reset penuh dan Superadmin baru telah dibuat.";

        }

    } catch (Exception $e) {
        $error = "Terjadi kesalahan saat reset: " . htmlspecialchars($e->getMessage());
    }
}

?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>System Reset – Gudang Final v2</title>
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

    <div class="card-header bg-danger text-white">
        <strong>System Reset – Gudang Final v2</strong>
    </div>

    <div class="card-body">

        <p class="small">
            Halaman ini hanya dapat digunakan oleh <strong>Administrator</strong>.
            Gunakan dengan sangat hati-hati karena tindakan ini bersifat permanen.
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger small"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success small"><?= $success ?></div>
        <?php endif; ?>

        <div class="alert alert-warning small">
            <strong>Peringatan:</strong><br>
            - Mode <em>Reset Data</em> akan menghapus seluruh transaksi & stok, tetapi user tetap aman.<br>
            - Mode <em>Reset Penuh</em> akan menghapus SEMUA user, barang, dan transaksi. Sistem mulai dari nol.
        </div>

        <form method="post" onsubmit="return confirm('Yakin ingin melanjutkan proses reset? Tindakan ini TIDAK BISA dibatalkan!');">

            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken(); ?>">

            <div class="mb-3">
                <label class="form-label">Pilih Mode Reset</label>
                <select name="mode" id="mode-select" class="form-select" onchange="toggleAdminBox()">
                    <option value="data_only">Reset Data (Barang & Transaksi)</option>
                    <option value="full_reset">Reset Penuh (Users + Data)</option>
                </select>
            </div>

            <div id="admin-box" class="border rounded p-3 mb-3 d-none">
                <h6>Data Superadmin Baru</h6>

                <div class="mb-2">
                    <label class="form-label">Nama Superadmin</label>
                    <input type="text" name="admin_name" value="Super Admin" class="form-control">
                </div>

                <div class="mb-2">
                    <label class="form-label">Email Superadmin</label>
                    <input type="email" name="admin_email" value="superadmin@example.com" class="form-control">
                </div>

                <div class="mb-2">
                    <label class="form-label">Password Superadmin</label>
                    <input type="text" name="admin_pass" value="superadmin123" class="form-control">
                    <small class="text-muted">Password ini dapat diubah setelah login.</small>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php?url=dashboard/index" class="btn btn-secondary">← Kembali ke Dashboard</a>
                <button class="btn btn-danger">Jalankan Reset</button>
            </div>

        </form>

    </div>

    <div class="card-footer text-center text-muted small">
        &copy; <?= date('Y'); ?> Gudang Final v2
    </div>

</div>

</div>
</div>
</div>

<script>
function toggleAdminBox() {
    let mode = document.getElementById('mode-select').value;
    let box  = document.getElementById('admin-box');
    if (mode === 'full_reset') box.classList.remove('d-none');
    else box.classList.add('d-none');
}
document.addEventListener('DOMContentLoaded', toggleAdminBox);
</script>

</body>
</html>
