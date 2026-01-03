<?php
include 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = mysqli_query($conn, "SELECT * FROM berita WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

include 'includes/header.php';
?>

<main>

<style>
/* ===== BACKGROUND GLOBAL (SAMA DENGAN INDEX.PHP) ===== */
body{
  margin:0;
  font-family:'Segoe UI', sans-serif;
  color:#222;
  background:#f5f7fb;
}

body::before{
  content:"";
  position:fixed;
  inset:0;
  background:
    linear-gradient(
      rgba(255,255,255,.88),
      rgba(255,255,255,.88)
    ),
    url('assets/img/sgr.jpg') center / 900px repeat;
  z-index:-1;
}

/* ===== WRAPPER ===== */
main{
  padding-top:40px;
  padding-bottom:80px;
}

/* ================= PAGE ================= */
.detail-berita{
  max-width:900px;
  margin:60px auto 120px;
  padding:0 20px;
}

/* ================= IMAGE ================= */
.detail-berita img{
  width:100%;
  max-height:420px;
  object-fit:cover;
  border-radius:18px;
  margin-bottom:35px;
  box-shadow:0 12px 30px rgba(0,0,0,.08);
}

/* ================= TITLE ================= */
.detail-berita h1{
  font-size:34px;
  font-weight:800;
  color:#0b2c5d;
  line-height:1.3;
  margin-bottom:15px;
}

/* ================= META ================= */
.berita-meta{
  font-size:14px;
  font-weight:600;
  color:#888;
  margin-bottom:35px;
}

/* ================= CONTENT ================= */
.berita-content{
  font-size:16px;
  line-height:1.9;
  color:#333;
}

.berita-content p{
  margin-bottom:20px;
}

/* ================= BACK ================= */
.back-link{
  display:inline-block;
  margin-top:50px;
  text-decoration:none;
  font-weight:700;
  color:#0b2c5d;
  border-bottom:2px solid transparent;
  transition:.3s;
}

.back-link:hover{
  border-color:#0b2c5d;
}

/* ================= RESPONSIVE ================= */
@media(max-width:600px){
  .detail-berita h1{
    font-size:26px;
  }
}
</style>

<section class="detail-berita">

<?php if ($data): ?>

<?php
  /* ================= PATH YANG BENAR ================= */

  // PATH SERVER (UNTUK file_exists)
  $serverPath = __DIR__ . "/uploads/berita/" . $data['foto'];

  // PATH URL (UNTUK <img src>)
  $urlPath = "uploads/berita/" . $data['foto'];

  if (!empty($data['foto']) && file_exists($serverPath)) {
    $fotoBerita = $urlPath;
  } else {
    $fotoBerita = "assets/img/default-berita.jpg";
  }
?>

  <img src="<?= $fotoBerita ?>" alt="<?= htmlspecialchars($data['judul']); ?>">

  <h1><?= htmlspecialchars($data['judul']); ?></h1>

  <div class="berita-meta">
    <?= date('d F Y', strtotime($data['tanggal'])); ?>
  </div>

  <div class="berita-content">
    <?= nl2br(htmlspecialchars($data['isi'])); ?>
  </div>

  <a href="berita.php" class="back-link">← Kembali ke Daftar Berita</a>

<?php else: ?>

  <p>Berita tidak ditemukan.</p>

<?php endif; ?>

</section>

</main>

<?php include 'includes/footer.php'; ?>
