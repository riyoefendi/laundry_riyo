<?php
include "../config/db.php";
$title = "Edit Customer";

$id = $_GET['id'];
$q  = mysqli_query($conn, "SELECT * FROM customer WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

// Update data
if(isset($_POST['update'])){
  $nama   = $_POST['nama'];
  $telepon= $_POST['telepon'];
  $alamat = $_POST['alamat'];

  mysqli_query($conn, "UPDATE customer 
                       SET customer_name='$nama', phone='$telepon', address='$alamat' 
                       WHERE id='$id'");
  header("Location: customer.php");
  exit;
}

ob_start();
?>
<h3 class="mb-4 animate-fadein">✏ Edit Customer</h3>

<form method="POST" class="row g-3 animate-slideup" style="animation-delay:0.2s">
  <div class="col-md-6">
    <label class="form-label">Nama Customer</label>
    <input type="text" name="nama" class="form-control" value="<?= $data['customer_name'] ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Telepon</label>
    <input type="text" name="telepon" class="form-control" value="<?= $data['phone'] ?>" required>
  </div>
  <div class="col-md-12">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="3" required><?= $data['address'] ?></textarea>
  </div>
  <div class="col-12">
    <button type="submit" name="update" class="btn btn-primary">💾 Update</button>
    <a href="customer.php" class="btn btn-secondary">↩ Kembali</a>
  </div>
</form>

<style>
@keyframes fadeIn {
  from { opacity:0; transform:translateY(-10px); }
  to { opacity:1; transform:translateY(0); }
}
.animate-fadein { opacity:0; animation: fadeIn 0.8s ease forwards; }

@keyframes slideUp {
  from { opacity:0; transform:translateY(20px); }
  to { opacity:1; transform:translateY(0); }
}
.animate-slideup { opacity:0; animation: slideUp 0.8s ease forwards; }
</style>

<?php
$content = ob_get_clean();
include "../includes/layout.php";
