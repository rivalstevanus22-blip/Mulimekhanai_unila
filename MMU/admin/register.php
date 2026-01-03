<?php
include '../config/database.php';

if(isset($_POST['daftar'])){
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
  if(mysqli_num_rows($cek) > 0){
    $error = "Username sudah terdaftar!";
  } else {
    mysqli_query($conn,"INSERT INTO admin VALUES(NULL,'$username','$password')");
    $success = "Admin berhasil dibuat!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI', Arial, sans-serif;
}

/* ===== BACKGROUND ===== */
body{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:linear-gradient(135deg, #0b2c5d, #1e5aa8);
}

/* ===== CARD ===== */
.register-box{
  width:380px;
  background:#fff;
  padding:35px;
  border-radius:15px;
  box-shadow:0 15px 40px rgba(0,0,0,0.25);
  animation:slideIn 0.8s ease;
}

@keyframes slideIn{
  from{opacity:0; transform:translateY(25px);}
  to{opacity:1; transform:translateY(0);}
}

/* ===== TITLE ===== */
.register-box h2{
  text-align:center;
  margin-bottom:25px;
  color:#0b2c5d;
  letter-spacing:1px;
}

/* ===== INPUT ===== */
.register-box input{
  width:100%;
  padding:12px 14px;
  margin-bottom:15px;
  border-radius:8px;
  border:1px solid #ccc;
  font-size:14px;
  transition:0.3s;
}

.register-box input:focus{
  border-color:#1e5aa8;
  outline:none;
  box-shadow:0 0 5px rgba(30,90,168,0.3);
}

/* ===== BUTTON ===== */
.register-box button{
  width:100%;
  padding:12px;
  background:linear-gradient(135deg, #0b2c5d, #1e5aa8);
  border:none;
  border-radius:8px;
  color:#fff;
  font-size:15px;
  font-weight:bold;
  cursor:pointer;
  transition:0.3s;
}

.register-box button:hover{
  transform:translateY(-2px);
  box-shadow:0 8px 20px rgba(11,44,93,0.4);
}

/* ===== MESSAGE ===== */
.success{
  background:#e9f9ee;
  color:#1e8449;
  padding:10px;
  border-radius:8px;
  margin-bottom:15px;
  text-align:center;
  font-size:14px;
}

.error{
  background:#ffecec;
  color:#c0392b;
  padding:10px;
  border-radius:8px;
  margin-bottom:15px;
  text-align:center;
  font-size:14px;
}

/* ===== LINK ===== */
.register-box p{
  text-align:center;
  margin-top:18px;
  font-size:14px;
}

.register-box a{
  color:#1e5aa8;
  text-decoration:none;
  font-weight:600;
}

.register-box a:hover{
  text-decoration:underline;
}

/* ===== RESPONSIVE ===== */
@media(max-width:420px){
  .register-box{
    width:90%;
    padding:25px;
  }
}
</style>
</head>
<body>

<div class="register-box">
  <h2>REGISTER ADMIN</h2>

  <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
  <?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>

  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="daftar">Daftar</button>
  </form>

  <p>
    Sudah punya akun? <a href="login.php">Login Admin</a>
  </p>
</div>

</body>
</html>
