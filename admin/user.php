<?php
include "../config/db.php";
$title = "Data User";

// Tambah Data
if(isset($_POST['tambah'])){
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  $level = $_POST['level'];
  mysqli_query($conn, "INSERT INTO user(name,email,password,id_level) 
                       VALUES('$nama','$email','$password','$level')");
}

// Hapus Data
if(isset($_GET['hapus'])){
  $id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM user WHERE id='$id'");
}

ob_start();
?>
<h3 class="mb-4 animate-fadein">👤 Data User</h3>

<form method="POST" class="row g-3 mb-4 animate-slideup">
  <div class="col-md-3">
    <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
  </div>
  <div class="col-md-3">
    <input type="email" name="email" class="form-control" placeholder="Email" required>
  </div>
  <div class="col-md-2">
    <input type="password" name="password" class="form-control" placeholder="Password" required>
  </div>
  <div class="col-md-2">
    <select name="level" class="form-select" required>
      <option value="">-- Pilih Level --</option>
      <option value="1">Administrator</option>
      <option value="2">Operator</option>
      <option value="3">Pimpinan</option>
    </select>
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
      <th>Nama</th>
      <th>Email</th>
      <th>Level</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php
  $no=1;
  $q = mysqli_query($conn, "SELECT u.*, l.level_name FROM user u 
                             LEFT JOIN level l ON u.id_level=l.id");
  while($r=mysqli_fetch_assoc($q)){
    echo "<tr class='animate-row'>
      <td>$no</td>
      <td>{$r['name']}</td>
      <td>{$r['email']}</td>
      <td>{$r['level_name']}</td>
      <td>
        <a href='?hapus={$r['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus user?\")'>Hapus</a>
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
  background-color: #e9f7ef !important;
  transform: scale(1.01);
  transition: all 0.2s ease;
}

/* Row appear animation */
@keyframes rowFade {
  from { opacity:0; transform:translateX(-15px); }
  to { opacity:1; transform:translateX(0); }
}
.animate-row {
  animation: rowFade 0.5s ease forwards;
}
</style>

<?php
$content = ob_get_clean();
include "../includes/layout.php";
