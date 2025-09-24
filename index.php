<?php
session_start();
if(!isset($_SESSION['user_id'])){
  header("Location: login.php");
  exit;
}
include "config/db.php";
$title = "Dashboard";

ob_start();
?>

<h2 class="mb-4 text-center fw-bold animate-fadein">👋 Selamat Datang di Sistem Laundry</h2>

<div class="row g-4">
<?php if($_SESSION['level']==1): // ADMIN ?>
  <div class="col-md-4 animate-slideup">
    <div class="card bg-primary text-white shadow h-100 hover-zoom">
      <div class="card-body text-center">
        <h5 class="card-title">👥 Customer</h5>
        <p class="card-text">Kelola data pelanggan laundry.</p>
        <a href="admin/customer.php" class="btn btn-light btn-sm">Lihat Data</a>
      </div>
    </div>
  </div>
  <div class="col-md-4 animate-slideup" style="animation-delay:0.2s">
    <div class="card bg-success text-white shadow h-100 hover-zoom">
      <div class="card-body text-center">
        <h5 class="card-title">🧺 Jenis Service</h5>
        <p class="card-text">Kelola jenis layanan laundry.</p>
        <a href="admin/service.php" class="btn btn-light btn-sm">Lihat Data</a>
      </div>
    </div>
  </div>
  <div class="col-md-4 animate-slideup" style="animation-delay:0.4s">
    <div class="card bg-warning text-dark shadow h-100 hover-zoom">
      <div class="card-body text-center">
        <h5 class="card-title">👤 User</h5>
        <p class="card-text">Kelola user dan operator.</p>
        <a href="admin/user.php" class="btn btn-dark btn-sm">Lihat Data</a>
      </div>
    </div>
  </div>

<?php elseif($_SESSION['level']==2): // OPERATOR ?>
  <div class="col-md-6 animate-slideup">
    <div class="card bg-info text-white shadow h-100 hover-zoom">
      <div class="card-body text-center">
        <h5 class="card-title">📝 Transaksi Laundry</h5>
        <p class="card-text">Input transaksi laundry customer.</p>
        <a href="operator/transaksi.php" class="btn btn-light btn-sm">Mulai Transaksi</a>
      </div>
    </div>
  </div>
  <div class="col-md-6 animate-slideup" style="animation-delay:0.3s">
    <div class="card bg-secondary text-white shadow h-100 hover-zoom">
      <div class="card-body text-center">
        <h5 class="card-title">✅ Pickup</h5>
        <p class="card-text">Proses pengambilan laundry customer.</p>
        <a href="operator/pickup.php" class="btn btn-light btn-sm">Lihat Pickup</a>
      </div>
    </div>
  </div>

<?php elseif($_SESSION['level']==3): // PIMPINAN ?>
  <div class="col-md-12 animate-slideup">
    <div class="card bg-dark text-white shadow h-100 hover-zoom">
      <div class="card-body text-center">
        <h5 class="card-title">📊 Laporan Penjualan</h5>
        <p class="card-text">Lihat laporan pendapatan laundry per bulan.</p>
        <a href="pimpinan/laporan.php" class="btn btn-light btn-sm">Lihat Laporan</a>
      </div>
    </div>
  </div>
<?php endif; ?>
</div>

<style>
/* Fade in effect */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadein {
  animation: fadeIn 1s ease forwards;
}

/* Slide up effect */
@keyframes slideUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-slideup {
  opacity: 0;
  animation: slideUp 0.8s ease forwards;
}

/* Hover zoom effect */
.hover-zoom {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-zoom:hover {
  transform: scale(1.05);
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}
</style>

<?php
$content = ob_get_clean();
include "includes/layout.php";
