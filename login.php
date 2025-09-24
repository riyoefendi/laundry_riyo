<?php
session_start();
include "config/db.php";


if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $sql = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$pass'");
    $row = mysqli_fetch_assoc($sql);

    if($row){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['level']   = $row['id_level'];

        if($row['id_level'] == 1){ // Admin
            header("Location: admin/customer.php");
        } elseif($row['id_level'] == 2){ // Operator
            header("Location: operator/transaksi.php");
        } elseif($row['id_level'] == 3){ // Pimpinan
            header("Location: pimpinan/laporan.php");
        }
    } else {
        $error = "Email / Password salah!";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
  <title>Login Laundry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      .blink {
    font-size: 38.5px;
    font-weight: bold;
    color: red;
    animation: blink-animation 1s steps(1, end) infinite;
    text-justify: blink;
    animation: blink 10s infinite;
  }
 body {
            margin: 0;
            height: 100vh;
            background-image: url('background.jpg'); 
            background-size: cover; 
            background-position: center center; 
            background-attachment: fixed; 
        }
  </style>
</head>
<body class="bg-light d-flex align-items-center vh-100">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <marquee behavior="" direction=""><p class="blink">PT. Laundry Sederhana</p></marquee>
      <div class="card shadow-lg">
        <div class="card-header text-center bg-primary text-white">
          <h4>Login Laundry</h4>
        </div>
        <div class="card-body">
          <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
          <form method="POST">
            <div class="mb-3">
              <label>Email</label>
              <input type="text" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
