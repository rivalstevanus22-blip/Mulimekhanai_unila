<?php include 'includes/header.php'; ?>

<style>
/* ===== BACKGROUND GLOBAL (SAMA KONSEP INDEX.PHP) ===== */
body{
  margin:0;
  font-family:'Segoe UI', sans-serif;
  color:#222;
  background:#f4f7fb;
}

body::before{
  content:"";
  position:fixed;
  inset:0;
  background:
    linear-gradient(
      rgba(255,255,255,0.9),
      rgba(255,255,255,0.9)
    ),
    url('assets/img/sgr.jpg') center / 900px repeat;
  z-index:-1;
}

/* ================= HALAMAN SOSIAL ================= */
.social-section {
  max-width: 960px;
  margin: 90px auto 130px;
  padding: 0 20px;
}

/* ================= TITLE ================= */
.social-title {
  font-size: 28px;
  font-weight: 800;
  color: #0b2c5d;
  margin-bottom: 45px;
  position: relative;
  padding-left: 15px;
}

.social-title::before{
  content:"";
  position:absolute;
  left:0;
  top:5px;
  width:5px;
  height:28px;
  background:#0b2c5d;
  border-radius:4px;
}

/* ================= GRID ================= */
.social-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 35px;
}

/* ================= LINK WRAPPER ================= */
.social-link{
  text-decoration:none;
  color:inherit;
}

/* ================= CARD ================= */
.social-card {
  background: #ffffff;
  border-radius: 18px;
  padding: 35px 25px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
  transition: transform 0.35s ease, box-shadow 0.35s ease;
  cursor: pointer;
}

.social-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 18px 45px rgba(0,0,0,0.12);
}

/* ================= ICON ================= */
.social-icon {
  font-size: 42px;
  margin-bottom: 18px;
}

/* ================= TEXT ================= */
.social-name {
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 10px;
  color:#0b2c5d;
}

.social-handle {
  font-size: 15px;
  color: #555;
  font-weight: 500;
}

/* ================= WARNA IKON ================= */
.instagram { color: #e1306c; }
.tiktok { color: #000000; }
.youtube { color: #ff0000; }

/* ================= RESPONSIVE ================= */
@media (max-width: 600px) {
  .social-title {
    font-size: 22px;
  }

  .social-card{
    padding:30px 20px;
  }
}
</style>

<section class="social-section">
  <h2 class="social-title">Sosial Media Resmi</h2>

  <div class="social-grid">

    <!-- INSTAGRAM -->
    <a href="https://www.instagram.com/mulimekhanai.unila" 
       target="_blank" 
       class="social-link">
      <div class="social-card">
        <div class="social-icon instagram">📸</div>
        <div class="social-name">Instagram</div>
        <div class="social-handle">mulimekhanai.unila</div>
      </div>
    </a>

    <!-- TIKTOK -->
    <a href="https://www.tiktok.com/@mulimekhanaiunila" 
       target="_blank" 
       class="social-link">
      <div class="social-card">
        <div class="social-icon tiktok">🎵</div>
        <div class="social-name">TikTok</div>
        <div class="social-handle">mulimekhanaiunila</div>
      </div>
    </a>

    <!-- YOUTUBE -->
    <a href="https://www.youtube.com/@mulimekhanaiunila" 
       target="_blank" 
       class="social-link">
      <div class="social-card">
        <div class="social-icon youtube">▶️</div>
        <div class="social-name">YouTube</div>
        <div class="social-handle">Muli Mekhanai Unila</div>
      </div>
    </a>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
