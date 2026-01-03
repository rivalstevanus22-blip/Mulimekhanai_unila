<?php
include 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = mysqli_query($conn, "SELECT * FROM profil WHERE id=$id LIMIT 1");
$data = mysqli_fetch_assoc($query);

include 'includes/header.php';
?>

<main>

<style>

/* ===== BACKGROUND GLOBAL (SAMA SEPERTI INDEX.PHP) ===== */
body{
  margin:0;
  font-family:'Segoe UI', sans-serif;
  color:#222;
  position:relative;
  background:#ffffff;
}

body::before{
  content:"";
  position:fixed;
  inset:0;
  background:url('assets/img/bg.jpg') center / cover no-repeat;
  opacity:0.34; /* OPACITY 34% */
  z-index:-1;
}

/* ================= DETAIL PROFIL ================= */
.detail-wrapper{
  max-width:900px;
  margin:80px auto 100px;
  padding:0 20px;
}

/* ================= FOTO ================= */
.detail-photo{
  width:100%;
  height:420px;
  border-radius:28px;
  overflow:hidden;
  box-shadow:0 20px 50px rgba(0,0,0,0.12);
  margin-bottom:40px;
}

.detail-photo img{
  width:100%;
  height:100%;
  object-fit:cover;
}

/* ================= INFO ================= */
.detail-info{
  text-align:center;
}

.detail-info h1{
  font-size:34px;
  font-weight:800;
  color:#0b2c5d;
  margin-bottom:10px;
}

.detail-jabatan{
  font-size:16px;
  font-weight:600;
  color:#777;
  margin-bottom:35px;
}

/* ================= DESKRIPSI ================= */
.detail-desc{
  font-size:16px;
  line-height:2;
  color:#444;
  text-align:justify;
  max-width:760px;
  margin:0 auto 60px;
}

/* ================= BUTTON ================= */
.back-btn{
  display:inline-block;
  padding:14px 34px;
  background:#0b2c5d;
  color:#fff;
  border-radius:30px;
  text-decoration:none;
  font-weight:600;
  transition:.3s;
}

.back-btn:hover{
  background:#08305c;
  transform:translateY(-2px);
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px){
  .detail-photo{
    height:300px;
    border-radius:20px;
  }

  .detail-info h1{
    font-size:28px;
  }
}
</style>

<?php if ($data): ?>

<section class="detail-wrapper">

  <?php
    $foto = (!empty($data['foto']) && file_exists("uploads/profil/".$data['foto']))
      ? "uploads/profil/".$data['foto']
      : "assets/img/default-profil.jpg";
  ?>

  <div class="detail-photo">
    <img src="<?= $foto; ?>" alt="<?= htmlspecialchars($data['nama']); ?>">
  </div>

  <div class="detail-info">
    <h1><?= htmlspecialchars($data['nama']); ?></h1>
    <div class="detail-jabatan"><?= htmlspecialchars($data['jabatan']); ?></div>
  </div>

  <div class="detail-desc">
    <?= nl2br(htmlspecialchars($data['deskripsi'])); ?>
  </div>

  <div style="text-align:center;">
    <a href="profil.php" class="back-btn">← Kembali ke Daftar Profil</a>
  </div>

</section>

<?php else: ?>

<section class="detail-wrapper" style="text-align:center;">
  <h2>Profil tidak ditemukan</h2>
  <a href="profil.php" class="back-btn">Kembali</a>
</section>

<?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>
