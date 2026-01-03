<?php
session_start();
include '../config/database.php';

// PROTEKSI LOGIN
if(!isset($_SESSION['admin'])){
  header("Location: login.php");
  exit;
}

if(isset($_POST['simpan'])){
  $judul = mysqli_real_escape_string($conn, $_POST['judul']);
  $isi   = mysqli_real_escape_string($conn, $_POST['isi']);

  $foto = $_FILES['foto']['name'];
  $tmp  = $_FILES['foto']['tmp_name'];

  if($foto != ''){
    move_uploaded_file($tmp, "../uploads/berita/".$foto);
  }

  mysqli_query($conn,"INSERT INTO berita VALUES(NULL,'$judul','$isi','$foto',NOW())");
  header("Location: dashboard-admin.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Berita</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI', Arial, sans-serif;
}

body{
  background:#f4f7fb;
}

/* ===== HEADER ===== */
.header{
  background:linear-gradient(135deg, #0b2c5d, #1e5aa8);
  color:#fff;
  padding:20px 30px;
}

.header h2{
  font-size:22px;
}

/* ===== CONTAINER ===== */
.container{
  padding:30px;
  max-width:900px;
  margin:auto;
}

/* ===== CARD ===== */
.card{
  background:#fff;
  border-radius:15px;
  padding:30px;
  box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

/* ===== FORM ===== */
.card label{
  font-weight:600;
  color:#0b2c5d;
}

.card input,
.card textarea{
  width:100%;
  padding:12px;
  margin:8px 0 20px;
  border-radius:8px;
  border:1px solid #ccc;
  font-size:14px;
}

.card textarea{
  min-height:180px;
  resize:vertical;
}

.card input:focus,
.card textarea:focus{
  border-color:#1e5aa8;
  outline:none;
  box-shadow:0 0 5px rgba(30,90,168,0.3);
}

/* ===== BUTTON ===== */
.actions{
  display:flex;
  gap:15px;
}

.actions button,
.actions a{
  padding:12px 20px;
  border-radius:8px;
  border:none;
  cursor:pointer;
  text-decoration:none;
  font-weight:600;
}

.actions button{
  background:#1e5aa8;
  color:#fff;
}

.actions a{
  background:#eee;
  color:#333;
}

.actions button:hover{
  background:#0b2c5d;
}

.actions a:hover{
  background:#ddd;
}

@media(max-width:600px){
  .actions{
    flex-direction:column;
  }
}
</style>
</head>
<body>

<div class="header">
  <h2>Tambah Berita</h2>
</div>

<div class="container">
  <div class="card">
    <form method="post" enctype="multipart/form-data">

      <label>Judul Berita</label>
      <input type="text" name="judul" placeholder="Masukkan judul berita" required>

      <label>Isi Berita</label>
      <textarea name="isi" placeholder="Tulis isi berita..." required></textarea>

      <label>Foto Berita</label>
      <input type="file" name="foto" accept="image/*">

      <div class="actions">
        <button type="submit" name="simpan">💾 Simpan Berita</button>
        <a href="dashboard-admin.php">⬅ Kembali</a>
      </div>

    </form>
  </div>
</div>

</body>
</html>
