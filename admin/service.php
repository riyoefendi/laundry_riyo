<?php
include "../config/db.php";
$title = "Data Jenis Service";

// Tambah Data
if(isset($_POST['tambah'])){
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  mysqli_query($conn, "INSERT INTO type_of_service(service_name, price) VALUES('$nama','$harga')");
}

// Hapus Data
if(isset($_GET['hapus'])){
  $id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM type_of_service WHERE id='$id'");
}

ob_start();
?>
<h3 class="mb-4 animate-fadein">🧺 Data Jenis Service</h3>

<form method="POST" class="row g-3 mb-4 animate-slideup">
  <div class="col-md-4">
    <input type="text" name="nama" class="form-control" placeholder="Nama Service" required>
  </div>
  <div class="col-md-3">
    <input type="number" name="harga" class="form-control" placeholder="Harga per Kg" required>
  </div>
  <div class="col-md-2">
    <button type="submit" name="tambah" class="btn btn-success w-100">+ Tambah</button>
  </div>
</form>

<div class="table-responsive animate-fadein" style="animation-delay:0.3s">
<table class="table table-bordered table-striped table-hover shadow-sm">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>Nama Service</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php
  $no=1;
  $q = mysqli_query($conn, "SELECT * FROM type_of_service");
  while($r=mysqli_fetch_assoc($q)){
    echo "<tr class='animate-row' style='animation-delay:".($no*0.1)."s'>
      <td>$no</td>
      <td>{$r['service_name']}</td>
      <td>Rp ".number_format($r['price'])."</td>
      <td>
        <a href='?hapus={$r['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus data?\")'>Hapus</a>
      </td>
    </tr>";
    $no++;
  }
  ?>
  </tbody>
</table>
</div>

<style>
/* Fade In */
@keyframes fadeIn {
  from { opacity:0; transform:translateY(-10px); }
  to { opacity:1; transform:translateY(0); }
}
.animate-fadein {
  opacity:0;
  animation: fadeIn 0.8s ease forwards;
}

/* Slide Up */
@keyframes slideUp {
  from { opacity:0; transform:translateY(20px); }
  to { opacity:1; transform:translateY(0); }
}
.animate-slideup {
  opacity:0;
  animation: slideUp 0.8s ease forwards;
}

/* Table row hover */
.table-hover tbody tr:hover {
  background-color: #fef9e7 !important;
  transform: scale(1.01);
  transition: all 0.2s ease;
}

/* Row appear animation (staggered) */
@keyframes rowFade {
  from { opacity:0; transform:translateX(-15px); }
  to { opacity:1; transform:translateX(0); }
}
.animate-row {
  opacity:0;
  animation: rowFade 0.6s ease forwards;
}
</style>

<?php
$content = ob_get_clean();
include "../includes/layout.php";
