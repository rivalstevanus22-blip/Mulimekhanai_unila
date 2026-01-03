<?php
include 'includes/header.php';
include 'config/database.php';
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
.berita-page{
  max-width:1100px;
  margin:40px auto 100px;
  padding:0 20px;
}

/* ================= TITLE ================= */
.berita-page h2{
  font-size:32px;
  font-weight:800;
  color:#0b2c5d;
  margin-bottom:50px;
  position:relative;
}

.berita-page h2::after{
  content:"";
  position:absolute;
  left:0;
  bottom:-12px;
  width:70px;
  height:3px;
  background:#0b2c5d;
}

/* ================= LIST ================= */
.berita-list{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
  gap:35px;
}

/* ================= ITEM ================= */
.berita-item{
  background:#fff;
  border-radius:22px;
  overflow:hidden;
  box-shadow:0 12px 30px rgba(0,0,0,0.06);
  transition:.3s;
}

.berita-item:hover{
  transform:translateY(-6px);
  box-shadow:0 18px 45px rgba(0,0,0,0.08);
}

/* ================= IMAGE ================= */
.berita-item img{
  width:100%;
  height:200px;
  object-fit:cover;
}

/* ================= CONTENT ================= */
.berita-content{
  padding:25px;
}

.berita-content h3{
  margin:0 0 12px;
  font-size:20px;
  font-weight:700;
  line-height:1.4;
}

.berita-content h3 a{
  text-decoration:none;
  color:#0b2c5d;
  transition:.3s;
}

.berita-content h3 a:hover{
  color:#08305c;
}

.berita-date{
  font-size:13px;
  font-weight:600;
  color:#888;
}

/* ================= RESPONSIVE ================= */
@media(max-width:600px){
  .berita-page h2{
    font-size:26px;
  }
}
</style>

<section class="berita-page">
  <h2>Daftar Berita</h2>

  <div class="berita-list">
  <?php
  $query = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC");

  if(mysqli_num_rows($query) > 0){
    while($b = mysqli_fetch_assoc($query)){

      // ===== PATH FOTO (AMAN XAMPP) =====
      $serverPath = __DIR__ . "/uploads/berita/" . $b['foto'];
      $urlPath    = "uploads/berita/" . $b['foto'];

      if(!empty($b['foto']) && file_exists($serverPath)){
        $fotoBerita = $urlPath;
      } else {
        $fotoBerita = "assets/img/default-berita.jpg";
      }
  ?>
      <article class="berita-item">

        <a href="detail-berita.php?id=<?= $b['id']; ?>">
          <img src="<?= $fotoBerita ?>" alt="<?= htmlspecialchars($b['judul']); ?>">
        </a>

        <div class="berita-content">
          <h3>
            <a href="detail-berita.php?id=<?= $b['id']; ?>">
              <?= htmlspecialchars($b['judul']); ?>
            </a>
          </h3>

          <div class="berita-date">
            <?= date('d F Y', strtotime($b['tanggal'])); ?>
          </div>
        </div>

      </article>
  <?php
    }
  } else {
    echo "<p>Belum ada berita.</p>";
  }
  ?>
  </div>
</section>

</main>

<?php include 'includes/footer.php'; ?>
