<?php
session_start();
include "../config/database.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    $data  = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['admin'] = $data['username'];
        header("Location: dashboard-admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ===== RESET ===== */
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

/* ===== LOGIN CARD ===== */
.login-box{
  width:360px;
  background:#ffffff;
  padding:35px;
  border-radius:15px;
  box-shadow:0 15px 40px rgba(0,0,0,0.25);
  animation:fadeIn 0.8s ease;
}

/* ===== ANIMATION ===== */
@keyframes fadeIn{
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}

/* ===== TITLE ===== */
.login-box h2{
  text-align:center;
  margin-bottom:25px;
  color:#0b2c5d;
  letter-spacing:1px;
}

/* ===== INPUT ===== */
.login-box input{
  width:100%;
  padding:12px 14px;
  margin-bottom:15px;
  border-radius:8px;
  border:1px solid #ccc;
  font-size:14px;
  transition:0.3s;
}

.login-box input:focus{
  border-color:#1e5aa8;
  outline:none;
  box-shadow:0 0 5px rgba(30,90,168,0.3);
}

/* ===== BUTTON ===== */
.login-box button{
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

.login-box button:hover{
  transform:translateY(-2px);
  box-shadow:0 8px 20px rgba(11,44,93,0.4);
}

/* ===== ERROR ===== */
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
.login-box p{
  text-align:center;
  margin-top:18px;
  font-size:14px;
}

.login-box a{
  color:#1e5aa8;
  text-decoration:none;
  font-weight:600;
}

.login-box a:hover{
  text-decoration:underline;
}

/* ===== RESPONSIVE ===== */
@media(max-width:420px){
  .login-box{
    width:90%;
    padding:25px;
  }
}
</style>
</head>
<body>

<div class="login-box">
  <h2>ADMIN LOGIN</h2>

  <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Masuk</button>
  </form>

  <p>
    Belum punya akun? <a href="register.php">Daftar Admin</a>
  </p>
</div>

</body>
</html>
