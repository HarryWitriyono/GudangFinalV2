<?php
/**
 * Bagian 1/6 — Installer Gudang Final v2
 * Berisi:
 * - Session start
 * - Path app
 * - Environment detection
 * - Helper redirect
 * - Debug mode
 * - Layout header/footer (awal)
 */

session_start();

// -----------------------------------------------------
// Path aplikasi
// -----------------------------------------------------
$appRoot    = realpath(__DIR__ . '/..');
$configPath = $appRoot . '/app/config/config.php';

// -----------------------------------------------------
// Helper redirect antar step
// -----------------------------------------------------
function go_to_step($step, $extra = '')
{
    $qs = 'step=' . intval($step);
    if (isset($_GET['debug']) && $_GET['debug'] == '1') {
        $qs .= '&debug=1';
    }
    if ($extra) {
        $qs .= '&' . $extra;
    }
    header("Location: index.php?{$qs}");
    exit;
}

// -----------------------------------------------------
// Deteksi environment
// -----------------------------------------------------
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$env  = 'hosting';

if (strpos($host, 'localhost') !== false || strpos($host, '127.') !== false) {
    $env = 'local';
} elseif (strpos($host, 'infinityfreeapp.com') !== false || strpos($host, 'epizy.com') !== false) {
    $env = 'infinityfree';
}

// Mode debug
$debug = isset($_GET['debug']) && $_GET['debug'] == '1';

// -----------------------------------------------------
// Load config default jika ada
// -----------------------------------------------------
if (file_exists($configPath)) {
    require_once $configPath;
}

if (!defined('APP_NAME')) define('APP_NAME', 'Gudang Final v2');
if (!defined('BASE_URL')) define('BASE_URL', 'http://localhost/gudang_final_v2');

// -----------------------------------------------------
// Layout header
// -----------------------------------------------------
function render_header($title = 'Installer Gudang Final v2')
{
    global $env, $debug;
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
<div class="col-lg-9">
<div class="card shadow-sm">
  <div class="card-header bg-dark text-white d-flex justify-content-between">
      <strong>Installer Gudang Final v2</strong>
      <span class="badge bg-secondary"><?= strtoupper($env); ?></span>
      <?php if ($debug): ?>
        <span class="badge bg-danger">DEBUG</span>
      <?php endif; ?>
  </div>
  <div class="card-body">
<?php
}

// -----------------------------------------------------
// Layout footer (bagian awal)
// -----------------------------------------------------
function render_footer()
{
    global $debug;
?>
  </div>
  <div class="card-footer text-muted small text-center">
      &copy; <?= date('Y'); ?> Gudang Final v2 Installer
  </div>
</div>

<?php if ($debug): ?>
<div class="mt-3 card border-danger">
    <div class="card-header bg-danger text-white small">DEBUG INFO</div>
    <div class="card-body small">
        <strong>SESSION:</strong>
        <pre class="bg-light p-2 border"><?php print_r($_SESSION); ?></pre>
        <strong>SERVER:</strong>
        <pre class="bg-light p-2 border"><?php print_r($_SERVER); ?></pre>
    </div>
</div>
<?php endif; ?>

</div>
</div>
</div>
</body>
</html>
<?php
}
