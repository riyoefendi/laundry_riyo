<?php
include "../config/db.php";
$title = "Transaksi Laundry";

// === Tambah Transaksi Multi-Item ===
if(isset($_POST['simpan'])){
    $customer_id = $_POST['customer_id'];

    // buat transaksi utama (status default 0 = Baru)
    mysqli_query($conn,"INSERT INTO transaksi(customer_id,status,total,created_at) 
                        VALUES('$customer_id',0,0,NOW())");
    $transaksi_id = mysqli_insert_id($conn);

    $total = 0;
    foreach($_POST['service_id'] as $i => $service_id){
        $qty = $_POST['qty'][$i];
        if($service_id && $qty > 0){
            $s = mysqli_query($conn,"SELECT price FROM type_of_service WHERE id='$service_id'");
            $r = mysqli_fetch_assoc($s);
            $harga = $r['price'];
            $subtotal = $harga * $qty;
            $total += $subtotal;

            // status default 0 = Baru
            mysqli_query($conn,"INSERT INTO transaksi_detail(transaksi_id,service_id,qty,subtotal,status) 
                                VALUES('$transaksi_id','$service_id','$qty','$subtotal',0)");
        }
    }

    // Hitung Pajak 7%
    $tax = $total * 0.07;

    // Total setelah pajak
    $total_with_tax = $total + $tax;

    // update total dan pajak
    mysqli_query($conn,"UPDATE transaksi SET total='$total_with_tax' WHERE id='$transaksi_id'");
    echo "<script>alert('Transaksi berhasil disimpan!'); window.location='pickup.php';</script>";
    exit;
}

ob_start();
?>

<h3 class="mb-4">🧺 Transaksi Laundry (Multi-Item)</h3>

<form method="POST" class="shadow p-3 bg-light rounded">
  <div class="row mb-3">
    <div class="col-md-4">
      <label>Customer</label>
      <select name="customer_id" class="form-select" required>
        <option value="">-- Pilih Customer --</option>
        <?php
        $q = mysqli_query($conn,"SELECT * FROM customer");
        while($c=mysqli_fetch_assoc($q)){
          echo "<option value='{$c['id']}'>{$c['customer_name']} - {$c['phone']}</option>";
        }
        ?>
      </select>
    </div>
  </div>

  <table class="table table-bordered" id="itemTable">
    <thead class="table-dark text-center">
      <tr>
        <th>Service</th>
        <th>Qty (kg)</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>
          <select name="service_id[]" class="form-select" required>
            <option value="">-- Pilih Service --</option>
            <?php
            $s = mysqli_query($conn,"SELECT * FROM type_of_service");
            while($sv=mysqli_fetch_assoc($s)){
              echo "<option value='{$sv['id']}'>{$sv['service_name']} - Rp ".number_format($sv['price'])."</option>";
            }
            ?>
          </select>
        </td>
        <td><input type="number" name="qty[]" class="form-control" required></td>
        <td class="text-center">
          <button type="button" class="btn btn-danger btn-sm removeItem">❌</button>
        </td>
      </tr>
    </tbody>
  </table>

  <button type="button" id="addItem" class="btn btn-info btn-sm mb-3">+ Tambah Layanan</button>
  <br>
  <button type="submit" name="simpan" class="btn btn-success">💾 Simpan Transaksi</button>
</form>

<script>
// JS untuk tambah/hapus row item
document.getElementById('addItem').addEventListener('click', function(){
  let table = document.querySelector('#itemTable tbody');
  let newRow = table.rows[0].cloneNode(true);
  newRow.querySelectorAll('input, select').forEach(el => el.value = '');
  table.appendChild(newRow);
});

// Hapus row
document.addEventListener('click', function(e){
  if(e.target.classList.contains('removeItem')){
    let row = e.target.closest('tr');
    let table = row.closest('tbody');
    if(table.rows.length > 1){
      row.remove();
    }
  }
});
</script>

<?php
$content = ob_get_clean();
include "../includes/layout.php";
