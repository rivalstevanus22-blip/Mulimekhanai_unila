<?php
session_start();
include '../config/database.php';

// PROTEKSI LOGIN
if(!isset($_SESSION['admin'])){
  header("Location: login.php");
  exit;
}

// VALIDASI ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$q  = mysqli_query($conn,"SELECT * FROM profil WHERE id=$id");
$p  = mysqli_fetch_assoc($q);

if(!$p){
  header("Location: dashboard-admin.php");
  exit;
}

// PROSES UPDATE
if(isset($_POST['update'])){
  $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
  $jabatan   = mysqli_real_escape_string($conn, $_POST['jabatan']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

  // CEK UPLOAD FOTO
  if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $filename   = $_FILES['foto']['name'];
    $filetmp    = $_FILES['foto']['tmp_name'];
    $fileext    = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowed    = ['jpg','jpeg','png','gif'];

    if(in_array($fileext, $allowed)){
      // HAPUS FOTO LAMA
      if(!empty($p['foto']) && file_exists("../uploads/".$p['foto'])){
        unlink("../uploads/".$p['foto']);
      }
      // NAMAI FOTO BARU
      $newfilename = 'profil_'.$id.'_'.time().'.'.$fileext;
      move_uploaded_file($filetmp, "../uploads/".$newfilename);

      mysqli_query($conn,"
        UPDATE profil SET
          nama='$nama',
          jabatan='$jabatan',
          deskripsi='$deskripsi',
          foto='$newfilename'
        WHERE id=$id
      ");
    } else {
      echo "<script>alert('Ekstensi file tidak diperbolehkan!');</script>";
    }
  } else {
    // UPDATE TANPA FOTO
    mysqli_query($conn,"
      UPDATE profil SET
        nama='$nama',
        jabatan='$jabatan',
        deskripsi='$deskripsi'
      WHERE id=$id
    ");
  }

  header("Location: dashboard-admin.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Profil</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Arial, sans-serif;}
body{background:#f4f7fb;}

/* HEADER */
.header{background:linear-gradient(135deg, #0b2c5d, #1e5aa8);color:#fff;padding:20px 30px;}
.header h2{font-size:22px;}

/* CONTAINER */
.container{padding:30px;max-width:900px;margin:auto;}
.card{background:#fff;border-radius:15px;padding:30px;box-shadow:0 10px 30px rgba(0,0,0,0.1);}

/* FORM */
.card label{font-weight:600;color:#0b2c5d;}
.card input,.card textarea{width:100%;padding:12px;margin:8px 0 20px;border-radius:8px;border:1px solid #ccc;font-size:14px;}
.card textarea{min-height:160px;resize:vertical;}
.card input:focus,.card textarea:focus{border-color:#1e5aa8;outline:none;box-shadow:0 0 5px rgba(30,90,168,0.3);}
.card img{max-width:180px;border-radius:10px;margin-bottom:15px;}

/* BUTTON */
.actions{display:flex;gap:15px;}
.actions button,.actions a{padding:12px 20px;border-radius:8px;border:none;cursor:pointer;text-decoration:none;font-weight:600;}
.actions button{background:#1e5aa8;color:#fff;}
.actions a{background:#eee;color:#333;}
.actions button:hover{background:#0b2c5d;}
.actions a:hover{background:#ddd;}

@media(max-width:600px){.actions{flex-direction:column;}}
</style>
</head>
<body>

<div class="header">
  <h2>Edit Profil</h2>
</div>

<div class="container">
  <div class="card">
    <form method="post" enctype="multipart/form-data">

      <label>Nama</label>
      <input type="text" name="nama" value="<?= htmlspecialchars($p['nama']); ?>" required>

      <label>Jabatan</label>
      <input type="text" name="jabatan" value="<?= htmlspecialchars($p['jabatan']); ?>" required>

      <label>Deskripsi</label>
      <textarea name="deskripsi" required><?= htmlspecialchars($p['deskripsi']); ?></textarea>

      <label>Foto Profil</label>
      <?php if(!empty($p['foto']) && file_exists("../uploads/".$p['foto'])): ?>
        <img src="../uploads/<?= $p['foto']; ?>" alt="Foto Profil">
      <?php endif; ?>
      <input type="file" name="foto" accept="image/*">

      <div class="actions">
        <button type="submit" name="update">💾 Update Profil</button>
        <a href="dashboard-admin.php">⬅ Kembali</a>
      </div>

    </form>
  </div>
</div>

</body>
</html>
