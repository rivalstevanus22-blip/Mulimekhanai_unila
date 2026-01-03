<?php
include 'includes/header.php';
include 'config/database.php';

/* ================= PROFIL (UNTUK FOTO HERO) ================= */
$profil = mysqli_query($conn,"SELECT * FROM profil LIMIT 1");
$p = mysqli_fetch_assoc($profil);

/* FOTO KETUA */
$pathKetua = __DIR__."/uploads/profil/ketua.jpg";
$fotoKetua = file_exists($pathKetua)
  ? "uploads/profil/ketua.jpg"
  : "assets/img/default-profil.jpg";

/* FOTO WAKIL */
$pathWakil = __DIR__."/uploads/profil/wakil.jpg";
$fotoWakil = file_exists($pathWakil)
  ? "uploads/profil/wakil.jpg"
  : "assets/img/default-profil.jpg";
?>

<main>

<style>
/* ===== BACKGROUND GLOBAL ===== */
body{
  margin:0;
  font-family:'Segoe UI', sans-serif;
  color:#222;
  background:#f6f8fb;
  position:relative;
}

body::before{
  content:"";
  position:fixed;
  inset:0;
  background:
    linear-gradient(rgba(255,255,255,.7),rgba(255,255,255,.7)),
    url('assets/img/sgr.jpg');
  background-repeat:repeat;
  background-size:360px auto;
  opacity:.34;
  z-index:-1;
}

/* ===== INTRO ===== */
.intro{
  display:grid;
  grid-template-columns:1.2fr 1fr;
  gap:60px;
  margin:80px 0 120px;
  align-items:center;
}

.intro h1{
  font-size:42px;
  font-weight:800;
  margin-bottom:20px;
  color:#0b2c5d;
}

.intro p{
  font-size:17px;
  line-height:1.9;
  color:#444;
}

.intro-box{
  background:#f4f7fb;
  padding:45px;
  border-left:6px solid #0b2c5d;
  margin-top:30px;
  border-radius:10px;
}

/* ===== SLIDER ===== */
.intro-slider{
  position:relative;
  height:380px;
  border-radius:20px;
  overflow:hidden;
  box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.intro-slider img{
  position:absolute;
  inset:0;
  width:100%;
  height:100%;
  object-fit:cover;
  opacity:0;
  transition:opacity 1.2s ease;
}

.intro-slider img.active{
  opacity:1;
}

/* ===== SECTION ===== */
.section{
  margin-bottom:120px;
}

.section h2{
  font-size:28px;
  font-weight:800;
  margin-bottom:50px;
  color:#0b2c5d;
  position:relative;
}

.section h2::after{
  content:"";
  position:absolute;
  left:0;
  bottom:-12px;
  width:60px;
  height:3px;
  background:#0b2c5d;
}

/* ===== NILAI UTAMA ===== */
.timeline-wrap{
  overflow:hidden;
}

.timeline{
  display:flex;
  gap:40px;
  animation:roll 18s linear infinite;
}

.timeline-wrap:hover .timeline{
  animation-play-state:paused;
}

@keyframes roll{
  from{transform:translateX(0)}
  to{transform:translateX(-50%)}
}

.timeline-item{
  min-width:260px;
  background:#fff;
  border-radius:18px;
  padding:20px;
  text-align:center;
}

.timeline-item img{
  width:100%;
  height:160px;
  object-fit:cover;
  border-radius:14px;
  margin-bottom:15px;
}

.timeline-item h4{
  color:#0b2c5d;
  margin-bottom:8px;
}

/* ===== BERITA ===== */
.news-list{
  display:grid;
  gap:40px;
}

.news-item{
  display:grid;
  grid-template-columns:220px auto;
  gap:30px;
  align-items:center;
  border-bottom:1px solid #e0e0e0;
  padding-bottom:30px;
}

.news-item img{
  width:100%;
  height:140px;
  object-fit:cover;
  border-radius:16px;
}

.news-date{
  font-size:14px;
  color:#777;
  margin-bottom:6px;
}

.news-item h3 a{
  font-size:20px;
  color:#0b2c5d;
  text-decoration:none;
  font-weight:700;
}

/* ===== RESPONSIVE ===== */
@media(max-width:900px){
  .intro,.news-item{
    grid-template-columns:1fr;
  }
  .intro-slider{height:260px;}
}
</style>

<!-- ===== HERO ===== -->
<section class="intro">
  <div>
    <h1>Muli Mekhanai<br>Universitas Lampung</h1>
    <p>Muli Mekhanai Universitas Lampung merupakan organisasi representatif mahasiswa sebagai duta budaya dan wajah resmi Universitas Lampung.</p>
    <div class="intro-box">
      Mengusung nilai budaya Lampung sebagai fondasi karakter, kepemimpinan, dan integritas mahasiswa.
    </div>
  </div>

  <div class="intro-slider" id="introSlider">
    <img src="<?= $fotoKetua ?>" class="active">
    <img src="<?= $fotoWakil ?>">
  </div>
</section>

<!-- ===== NILAI UTAMA (KEMBALI) ===== -->
<section class="section">
  <h2>Nilai-Nilai Utama</h2>

  <div class="timeline-wrap">
    <div class="timeline">

      <div class="timeline-item">
        <img src="assets/img/foto2.jpg">
        <h4>Berbudaya</h4>
        <p>Menjunjung budaya Lampung.</p>
      </div>

      <div class="timeline-item">
        <img src="assets/img/foto3.jpg">
        <h4>Berintegritas</h4>
        <p>Beretika dan bertanggung jawab.</p>
      </div>

      <div class="timeline-item">
        <img src="assets/img/foto4.jpg">
        <h4>Berprestasi</h4>
        <p>Unggul di berbagai bidang.</p>
      </div>

      <div class="timeline-item">
        <img src="assets/img/foto5.jpg">
        <h4>Berdaya Saing</h4>
        <p>Siap tingkat nasional.</p>
      </div>

      <!-- duplikasi untuk animasi -->
      <div class="timeline-item">
        <img src="assets/img/foto2.jpg">
        <h4>Berbudaya</h4>
        <p>Menjunjung budaya Lampung.</p>
      </div>

      <div class="timeline-item">
        <img src="assets/img/foto3.jpg">
        <h4>Berintegritas</h4>
        <p>Beretika dan bertanggung jawab.</p>
      </div>

      <div class="timeline-item">
        <img src="assets/img/foto4.jpg">
        <h4>Berprestasi</h4>
        <p>Unggul di berbagai bidang.</p>
      </div>

      <div class="timeline-item">
        <img src="assets/img/foto5.jpg">
        <h4>Berdaya Saing</h4>
        <p>Siap tingkat nasional.</p>
      </div>

    </div>
  </div>
</section>

<!-- ===== BERITA ===== -->
<section class="section">
  <h2>Berita Terbaru</h2>

  <div class="news-list">
    <?php
    $query = mysqli_query($conn,"SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3");
    while($b = mysqli_fetch_assoc($query)){
      $fotoBerita = (!empty($b['foto']) && file_exists("uploads/berita/".$b['foto']))
        ? "uploads/berita/".$b['foto']
        : "assets/img/default-berita.jpg";
    ?>
      <div class="news-item">
        <img src="<?= $fotoBerita ?>">
        <div>
          <div class="news-date"><?= date('d F Y', strtotime($b['tanggal'])) ?></div>
          <h3>
            <a href="detail-berita.php?id=<?= $b['id'] ?>">
              <?= htmlspecialchars($b['judul']) ?>
            </a>
          </h3>
        </div>
      </div>
    <?php } ?>
  </div>
</section>

</main>

<script>
const slides=document.querySelectorAll('#introSlider img');
let i=0;
setInterval(()=>{
  slides[i].classList.remove('active');
  i=(i+1)%slides.length;
  slides[i].classList.add('active');
},4000);
</script>

<?php include 'includes/footer.php'; ?>
