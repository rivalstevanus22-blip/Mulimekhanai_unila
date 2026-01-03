<?php
session_start();
include '../config/database.php';

// PROTEKSI HALAMAN
if(!isset($_SESSION['admin'])){
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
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
  color:#333;
}

/* ===== HEADER ===== */
.header{
  background:linear-gradient(135deg, #0b2c5d, #1e5aa8);
  color:#fff;
  padding:20px 30px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  border-bottom-left-radius:15px;
  border-bottom-right-radius:15px;
}

.header h2{
  font-size:22px;
}

.header span{
  font-weight:500;
}

/* ===== MENU ===== */
.menu{
  display:flex;
  gap:15px;
  margin:20px 30px;
  flex-wrap:wrap;
}

.menu a{
  background:#fff;
  padding:12px 18px;
  border-radius:10px;
  text-decoration:none;
  color:#0b2c5d;
  font-weight:600;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
  transition:0.3s;
}

.menu a:hover{
  background:#1e5aa8;
  color:#fff;
  transform:translateY(-2px);
}

/* ===== SECTION ===== */
.section{
  padding:0 30px 30px;
}

/* ===== CARD GRID ===== */
.card-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
  gap:25px;
  margin-top:20px;
}

/* ===== CARD ITEM ===== */
.card-item{
  background:#fff;
  border-radius:15px;
  box-shadow:0 10px 25px rgba(0,0,0,0.1);
  overflow:hidden;
  transition:0.3s;
}

.card-item:hover{
  transform:translateY(-5px);
  box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

/* FOTO */
.card-item img{
  width:100%;
  height:180px;
  object-fit:cover;
}

/* CONTENT */
.card-content{
  padding:15px 20px;
}

.card-content h3{
  font-size:18px;
  color:#0b2c5d;
  margin-bottom:5px;
}

.card-content p, .card-content span{
  font-size:14px;
  color:#555;
  margin-bottom:10px;
  display:block;
}

/* TOMBOL AKSI */
.card-actions{
  display:flex;
  gap:10px;
  padding:0 20px 15px;
}

.card-actions a{
  flex:1;
  text-align:center;
  padding:8px 0;
  border-radius:8px;
  text-decoration:none;
  font-weight:600;
  color:#fff;
  transition:0.3s;
}

.edit{background:#1e5aa8;}
.edit:hover{background:#0b2c5d;}

.hapus{background:#c0392b;}
.hapus:hover{background:#a93226;}

/* RESPONSIVE */
@media(max-width:600px){
  .menu{
    flex-direction:column;
  }
  .card-content h3{font-size:16px;}
  .card-content p, .card-content span{font-size:13px;}
  .card-actions a{font-size:13px;}
}
</style>
</head>
<body>

<!-- HEADER -->
<div class="header">
  <h2>Dashboard Admin</h2>
  <span>👤 <?= $_SESSION['admin']; ?></span>
</div>

<!-- MENU -->
<div class="menu">
  <a href="tambah-berita.php">➕ Tambah Berita</a>
  <a href="tambah-profil.php">🧑‍💼 Tambah Profil</a>
  <a href="logout.php">🚪 Logout</a>
</div>

<!-- ================= DATA BERITA ================= -->
<div class="section">
  <h2>📰 Data Berita</h2>
  <div class="card-grid">
  <?php
  $q = mysqli_query($conn,"SELECT * FROM berita ORDER BY id DESC");
  while($b = mysqli_fetch_assoc($q)){
      $fotoBerita = (!empty($b['foto']) && file_exists("../uploads/berita/".$b['foto']))
                    ? "../uploads/berita/".$b['foto']
                    : "../assets/img/default-berita.jpg";
  ?>
    <div class="card-item">
      <img src="<?= $fotoBerita ?>" alt="<?= htmlspecialchars($b['judul']); ?>">
      <div class="card-content">
        <h3><?= htmlspecialchars($b['judul']); ?></h3>
        <span><?= date('d-m-Y', strtotime($b['tanggal'])); ?></span>
      </div>
      <div class="card-actions">
        <a href="edit-berita.php?id=<?= $b['id']; ?>" class="edit">Edit</a>
        <a href="hapus-berita.php?id=<?= $b['id']; ?>" onclick="return confirm('Hapus berita ini?')" class="hapus">Hapus</a>
      </div>
    </div>
  <?php } ?>
  </div>
</div>

<!-- ================= DATA PROFIL ================= -->
<div class="section">
  <h2>👥 Data Profil</h2>
  <div class="card-grid">
  <?php
  $qp = mysqli_query($conn,"SELECT * FROM profil ORDER BY id DESC");
  while($p = mysqli_fetch_assoc($qp)){
      $fotoProfil = (!empty($p['foto']) && file_exists("../uploads/profil/".$p['foto']))
                    ? "../uploads/profil/".$p['foto']
                    : "../assets/img/default-profil.jpg";
  ?>
    <div class="card-item">
      <img src="<?= $fotoProfil ?>" alt="<?= htmlspecialchars($p['nama']); ?>">
      <div class="card-content">
        <h3><?= htmlspecialchars($p['nama']); ?></h3>
        <p><?= htmlspecialchars($p['jabatan']); ?></p>
      </div>
      <div class="card-actions">
        <a href="edit-profil.php?id=<?= $p['id']; ?>" class="edit">Edit</a>
        <a href="hapus-profil.php?id=<?= $p['id']; ?>" onclick="return confirm('Hapus profil ini?')" class="hapus">Hapus</a>
      </div>
    </div>
  <?php } ?>
  </div>
</div>

</body>
</html>
