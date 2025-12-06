<?php
// Layout utama
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= isset($title) ? Security::e($title) : APP_NAME; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#0f172a">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-blue-900">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php?url=dashboard/index"><?= APP_NAME; ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExample">
      <?php if (Auth::check()): ?>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php?url=dashboard/index">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?url=barang/index">Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?url=barang/transaksi">Transaksi</a></li>
        <?php if (Auth::user()['role'] === 'admin'): ?>
        <li class="nav-item"><a class="nav-link" href="index.php?url=pengguna/index">Pengguna</a></li>
        <?php endif; ?>
      </ul>
      <span class="navbar-text me-3">
        <?= Security::e(Auth::user()['name'] ?? ''); ?> (<?= Security::e(Auth::user()['role'] ?? ''); ?>)
      </span>
      <a href="index.php?url=auth/logout" class="btn btn-outline-light btn-sm">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<main class="container py-4">
    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= Security::e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= Security::e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php
    // Render view spesifik
    if (isset($view)) {
        $viewFilePath = __DIR__ . '/../' . $view . '.php';
        if (file_exists($viewFilePath)) {
            require $viewFilePath;
        } else {
            echo '<p>View tidak ditemukan.</p>';
        }
    }
    ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
