<?php
include "../config/db.php";
$title = "Pickup Laundry";

// === Update Semua Detail Jadi Selesai ===
if(isset($_GET['selesai'])){
    $id = $_GET['selesai']; // transaksi_id
    mysqli_query($conn,"UPDATE transaksi_detail SET status=2 WHERE transaksi_id='$id'");
    mysqli_query($conn,"UPDATE transaksi SET status=2 WHERE id='$id'");
}

// === Update Transaksi ke Pickup ===
if(isset($_GET['pickup'])){
    $id = $_GET['pickup'];
    mysqli_query($conn,"UPDATE transaksi SET status=3 WHERE id='$id'");
}

// === Clear Data (opsional testing) ===
if(isset($_GET['clear'])){
    mysqli_query($conn,"DELETE FROM transaksi_detail");
    mysqli_query($conn,"DELETE FROM transaksi");
    echo "<script>alert('Semua data transaksi berhasil dihapus!'); window.location='pickup.php';</script>";
    exit;
}

// Ambil data transaksi + detail
$q = mysqli_query($conn,"SELECT 
    t.id AS transaksi_id, 
    c.customer_name, 
    t.total,
    t.status AS transaksi_status,
    t.created_at,
    d.id AS detail_id,
    s.service_name,
    d.qty, d.subtotal, d.status AS detail_status
FROM transaksi t
JOIN customer c ON t.customer_id=c.id
JOIN transaksi_detail d ON t.id = d.transaksi_id
JOIN type_of_service s ON d.service_id = s.id
ORDER BY t.id DESC");

$transaksi = [];
while($r = mysqli_fetch_assoc($q)){
    $id = $r['transaksi_id'];
    if(!isset($transaksi[$id])){
        $transaksi[$id] = [
            "id" => $id,
            "customer_name" => $r['customer_name'],
            "total" => $r['total'],
            "status" => $r['transaksi_status'],
            "created_at" => $r['created_at'],
            "details" => []
        ];
    }
    $transaksi[$id]['details'][] = [
        "detail_id" => $r['detail_id'],
        "service_name" => $r['service_name'],
        "qty" => $r['qty'],
        "subtotal" => $r['subtotal'],
        "status" => $r['detail_status']
    ];
}

ob_start();
?>

<h3 class="mb-4">Pickup Laundry</h3>

<a href="?clear=1" class="btn btn-danger mb-3"
   onclick="return confirm('Yakin mau hapus semua data transaksi?')">🗑️ Clear Data</a>

<div class="table-responsive">
  <table class="table table-bordered table-striped table-hover shadow-sm">
    <thead class="table-dark text-center">
      <tr>
        <th>No</th>
        <th>Customer</th>
        <th>Service</th>
        <th>Qty</th>
        <th>Subtotal</th>
        <th>Status</th>
        <th>Pajak (7,5%)</th> 
        <th>Total + Pajak</th>
        <th>Eksekusi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no=1;
      foreach($transaksi as $t){
          $rowspan = count($t['details']);
          $first = true;

          // cek apakah semua detail sudah selesai
          $allDone = true;
          foreach($t['details'] as $d){
              if($d['status'] < 2){ 
                  $allDone = false; 
                  break;
              }
          }

          $total = $t['total'];
          $tax = $total * 0.075; // Menghitung pajak 7%
          $total_with_tax = $total + $tax; // Total setelah pajak

          foreach($t['details'] as $d){
              if($d['status']==0){
                $status = "<span class='badge bg-warning'>Baru</span>";
              } elseif($d['status']==1){
                $status = "<span class='badge bg-primary'>Diproses</span>";
              } else {
                $status = "<span class='badge bg-success'>Selesai</span>";
              }

              echo "<tr class='text-center'>";
              if($first){
                  echo "<td rowspan='$rowspan'>$no</td>
                        <td rowspan='$rowspan'>{$t['customer_name']}<br><small>{$t['created_at']}</small></td>";
                  $first=false;
              }
              echo "<td>{$d['service_name']}</td>
                    <td>{$d['qty']} kg</td>
                    <td>Rp ".number_format($d['subtotal'])."</td>
                    <td>$status</td>
                    <td>Rp ".number_format($d['subtotal'] * 0.07)."</td> <!-- Pajak per item (7%) -->
                    <td>Rp ".number_format($d['subtotal'] + ($d['subtotal'] * 0.07))."</td> <!-- Total + Pajak per item -->
              </tr>";
          }

          // baris total + aksi
          echo "<tr class='fw-bold bg-light text-center'>
                  <td colspan='5' class='text-end'>Total</td>
                  <td>Rp ".number_format($total)."</td>
                  <td>Rp ".number_format($tax)."</td> <!-- Pajak Total -->
                  <td>Rp ".number_format($total_with_tax)."</td> <!-- Total + Pajak -->
                  <td>";
          if($t['status']==0 || $t['status']==1){
              echo "<a href='?selesai={$t['id']}' class='btn btn-success btn-sm'>Selesaikan Semua</a>";
          } elseif($t['status']==2){
              echo "<a href='?pickup={$t['id']}' class='btn btn-dark btn-sm'>Pickup</a>";
          } elseif($t['status']==3){
              echo "<span class='badge bg-secondary'>Sudah Diambil</span>";
          }
          echo "</td></tr>";

          $no++;
      }
      ?>
    </tbody>
  </table>
</div>

<?php
$content = ob_get_clean();
include "../includes/layout.php";
