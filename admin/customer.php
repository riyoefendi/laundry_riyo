<?php
include "../config/db.php";
$title = "Data Customer";

ob_start();
?>
<h3 class="mb-4 animate-fadein">👥 Data Customer</h3>

<a href="customer_add.php" class="btn btn-success mb-3 animate-slideup">+ Tambah Customer</a>


<div class="table-responsive animate-fadein" style="animation-delay:0.2s">
<table class="table table-bordered table-striped table-hover shadow-sm">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Telepon</th>
      <th>Alamat</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php
  $no=1;
  $q = mysqli_query($conn, "SELECT * FROM customer");
  while($r=mysqli_fetch_assoc($q)){
    echo "<tr class='animate-row' style='animation-delay:".($no*0.1)."s'>
      <td>$no</td>
      <td>{$r['customer_name']}</td>
      <td>{$r['phone']}</td>
      <td>{$r['address']}</td>
      <td>
        <a href='customer_edit.php?id={$r['id']}' class='btn btn-warning btn-sm'>✏ Edit</a>
        <a href='customer_delete.php?id={$r['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus customer ini?\")'>🗑 Hapus</a>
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
  background-color: #eafaf1 !important;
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
