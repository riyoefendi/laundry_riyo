<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['user_id'])){
  // cek apakah file ini dipanggil dari root atau subfolder
  $basePath = (basename($_SERVER['PHP_SELF']) == 'index.php') ? "" : "../";
  header("Location: " . $basePath . "login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?? 'Laundry App' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; }
    .sidebar { height: 100vh; }
    .nav-link.active { background: rgba(255,255,255,0.2); border-radius: 5px; }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-2 d-md-block bg-dark sidebar p-3 text-white">
      <h4 class="text-center mb-4">
        <a href="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'index.php' : '../index.php' ?>" class="text-white text-decoration-none">
          Laundry
        </a>
      </h4>
      <ul class="nav flex-column">
        <?php if($_SESSION['level']==1): // ADMIN ?>
          <li class="nav-item"><a class="nav-link text-white" href="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'admin/customer.php' : '../admin/customer.php' ?>">📋 Customer</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'admin/service.php' : '../admin/service.php' ?>">🧺 Jenis Service</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'admin/user.php' : '../admin/user.php' ?>">👤 User</a></li>
        <?php elseif($_SESSION['level']==2): // OPERATOR ?>
          <li class="nav-item"><a class="nav-link text-white" href="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'operator/transaksi.php' : '../operator/transaksi.php' ?>">📝 Transaksi Laundry</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'operator/pickup.php' : '../operator/pickup.php' ?>">✅ Pickup</a></li>
        <?php elseif($_SESSION['level']==3): // PIMPINAN ?>
          <li class="nav-item"><a class="nav-link text-white" href="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'pimpinan/laporan.php' : '../pimpinan/laporan.php' ?>">📊 Laporan</a></li>
        <?php endif; ?>
        <li class="nav-item mt-3">
          <a class="nav-link text-danger" href="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'logout.php' : '../logout.php' ?>">🚪 Logout</a>
        </li>
      </ul>
    </nav>

    <!-- Main Content -->
    <main class="col-md-10 ms-sm-auto px-md-4 py-4">
      <?= $content ?? '' ?>
    </main>
  </div>
</div>
</body>
</html>
