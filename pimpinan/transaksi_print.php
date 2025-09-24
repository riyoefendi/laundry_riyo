<?php
include "../config/db.php";
$title = "Laporan Penjualan";

ob_start();
?>
<h3 class="mb-4">📊 Laporan Penjualan</h3>

<div class="d-flex gap-2 mb-3">
  <button onclick="window.print()" class="btn btn-success">
    🖨 Print Langsung
  </button>
</div>

<div class="table-responsive">
  <table class="table table-bordered table-striped table-hover shadow-sm">
    <thead class="table-dark text-center">
      <tr>
        <th>Bulan</th>
        <th>Customer</th>
        <th>Service</th>
        <th>Jumlah (kg)</th>
        <th>Subtotal</th>
        <th>Jumlah Transaksi</th>
        <th>Total Pendapatan</th>
        <th>Pajak (7.5%)</th>
        <th>Total + Pajak</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $totalPajak = 0; // Untuk menghitung total pajak keseluruhan
      $totalPendapatan = 0; // Untuk menghitung total pendapatan keseluruhan
      
      // ambil data transaksi bulanan dengan detail customer, service, qty, subtotal
      $sql = "
        SELECT 
            DATE_FORMAT(t.created_at, '%Y-%m') AS bulan,
            c.customer_name,
            s.service_name,
            d.qty,
            d.subtotal,
            COUNT(t.id) AS jml_transaksi,
            SUM(t.total) AS total
        FROM transaksi t
        JOIN transaksi_detail d ON t.id = d.transaksi_id
        JOIN customer c ON t.customer_id = c.id
        JOIN type_of_service s ON d.service_id = s.id
        WHERE t.status IN (2,3)
        GROUP BY DATE_FORMAT(t.created_at, '%Y-%m'), c.customer_name, s.service_name
        ORDER BY bulan DESC
      ";
      $q = mysqli_query($conn, $sql);

      if (mysqli_num_rows($q) > 0) {
        while ($r = mysqli_fetch_assoc($q)) {
          $bulanLabel = date("F Y", strtotime($r['bulan'] . "-01"));
          $customer_name = $r['customer_name'];
          $service_name = $r['service_name'];
          $qty = $r['qty'];
          $subtotal = $r['subtotal'];
          $jml_transaksi = number_format($r['jml_transaksi']);
          $total = $r['total'];

          // Hitung Pajak (7.5%)
          $pajak = $total * 0.075;
          $totalDenganPajak = $total + $pajak;

          // Menambahkan ke total keseluruhan
          $totalPajak += $pajak;
          $totalPendapatan += $total;

          // Format uang
          $subtotalFormatted = "Rp " . number_format($subtotal);
          $totalFormatted = "Rp " . number_format($total);
          $pajakFormatted = "Rp " . number_format($pajak);
          $totalDenganPajakFormatted = "Rp " . number_format($totalDenganPajak);

          echo "
            <tr class='text-center'>
              <td>{$bulanLabel}</td>
              <td>{$customer_name}</td>
              <td>{$service_name}</td>
              <td>{$qty} kg</td>
              <td>{$subtotalFormatted}</td>
              <td>{$jml_transaksi}</td>
              <td>{$totalFormatted}</td>
              <td>{$pajakFormatted}</td>
              <td>{$totalDenganPajakFormatted}</td>
            </tr>
          ";
        }
      } else {
        echo "
          <tr>
            <td colspan='9' class='text-center text-muted'>
              Belum ada data laporan
            </td>
          </tr>
        ";
      }
      ?>
    </tbody>
  </table>

  <!-- Menampilkan Total Pajak Keseluruhan -->
  <div class="d-flex justify-content-end mt-3">
    <div class="card shadow-sm" style="max-width: 400px; width: 100%; background-color: #f8f9fa;">
      <div class="card-body">
        <h5 class="card-title text-center">Ringkasan Pendapatan</h5>
        <div class="d-flex justify-content-between mb-3">
          <span>Total Pajak (7.5%)</span>
          <span class="fw-bold text-success">Rp <?php echo number_format($totalPajak); ?></span>
        </div>
        <div class="d-flex justify-content-between mb-3">
          <span>Total Pendapatan (Sebelum Pajak)</span>
          <span class="fw-bold text-primary">Rp <?php echo number_format($totalPendapatan); ?></span>
        </div>
        <div class="d-flex justify-content-between">
          <span class="fw-bold">Total Pendapatan + Pajak</span>
          <span class="fw-bold text-danger">Rp <?php echo number_format($totalPendapatan + $totalPajak); ?></span>
        </div>
      </div>
    </div>
  </div>

</div>

<style>
  .table-hover tbody tr:hover {
    background-color: #f3f9ff !important;
    transition: 0.3s;
  }

  /* biar rapih saat print */
  @media print {

    .btn,
    .mb-3,
    nav,
    header,
    footer {
      display: none !important;
    }

    body {
      background: #fff;
    }
  }
</style>

<?php
$content = ob_get_clean();
include "../includes/layout.php";
