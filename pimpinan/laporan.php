<?php
include "../config/db.php";
$title = "Laporan Penjualan";

ob_start();
?>
<h3 class="mb-4">📊 Laporan Penjualan</h3>

<a href="transaksi_print.php" target="" class="btn btn-primary mb-3">
  🖨 Print Laporan
</a>

<div class="table-responsive">
  <table class="table table-bordered table-striped table-hover shadow-sm">
    <thead class="table-dark text-center">
      <tr>
        <th>Bulan</th>
        <th>Jumlah Transaksi</th>
        <th>Total Pendapatan</th>
      </tr>
    </thead>
    <tbody>
      <?php
      // ambil data transaksi bulanan
      $sql = "
        SELECT DATE_FORMAT(t.created_at,'%Y-%m') AS bulan,
               COUNT(t.id) AS jml_transaksi,
               SUM(t.total) AS total
        FROM transaksi t
        -- hanya transaksi yang sudah selesai/pickup
        WHERE t.status IN (2,3)
        GROUP BY DATE_FORMAT(t.created_at,'%Y-%m')
        ORDER BY bulan DESC
      ";
      $q = mysqli_query($conn, $sql);

      if(mysqli_num_rows($q) > 0){
        while($r = mysqli_fetch_assoc($q)){
          $bulanLabel = date("F Y", strtotime($r['bulan']."-01"));
          $jml = number_format($r['jml_transaksi']);
          $total = "Rp ".number_format($r['total']);

          echo "
            <tr class='text-center'>
              <td>{$bulanLabel}</td>
              <td>{$jml}</td>
              <td>{$total}</td>
            </tr>
          ";
        }
      } else {
        echo "
          <tr>
            <td colspan='3' class='text-center text-muted'>
              Belum ada data laporan
            </td>
          </tr>
        ";
      }
      ?>
    </tbody>
  </table>
</div>

<style>
.table-hover tbody tr:hover {
  background-color: #f3f9ff !important;
  transition: 0.3s;
}
</style>

<?php
$content = ob_get_clean();
include "../includes/layout.php";
