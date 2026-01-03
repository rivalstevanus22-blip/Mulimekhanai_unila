<?php
include 'includes/header.php';
include 'config/database.php';
?>

<main>

<style>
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
    linear-gradient(rgba(255,255,255,.88), rgba(255,255,255,.88)),
    url('assets/img/sgr.jpg') center / 900px repeat;
  z-index:-1;
}
main{ padding-top:40px; padding-bottom:80px; }
.org-hero{
  max-width:1100px; margin:40px auto 100px; padding:0 20px;
  display:grid; grid-template-columns:1.2fr 1fr; gap:50px; align-items:center;
}
.org-hero img{
  width:100%; height:340px; object-fit:cover; border-radius:22px;
  box-shadow:0 15px 35px rgba(0,0,0,.15);
}
.org-hero h1{ font-size:36px; font-weight:800; color:#0b2c5d; margin-bottom:20px; }
.org-hero p{ font-size:16px; line-height:1.9; color:#444; }

.profil-page{ max-width:1100px; margin:0 auto 80px; padding:0 20px; }
.profil-page h2{ font-size:30px; font-weight:800; color:#0b2c5d; margin-bottom:50px; position:relative; }
.profil-page h2::after{ content:""; position:absolute; left:0; bottom:-12px; width:60px; height:3px; background:#0b2c5d; }

.profil-list{ display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:40px; }
.profil-item{
  background:#fff; border-radius:18px; box-shadow:0 10px 30px rgba(0,0,0,0.08);
  overflow:hidden; transition:.3s; text-decoration:none; color:inherit;
}
.profil-item:hover{ transform:translateY(-6px); box-shadow:0 18px 40px rgba(0,0,0,0.12); }
.profil-item img{ width:100%; height:260px; object-fit:cover; }

.profil-content{ padding:25px; text-align:center; }
.profil-content h3{ margin:0; font-size:20px; font-weight:700; color:#0b2c5d; }
.profil-jabatan{ font-size:14px; font-weight:600; color:#777; margin:8px 0 15px; }
.profil-content p{ font-size:14px; line-height:1.8; color:#444; }

@media(max-width:900px){ .org-hero{ grid-template-columns:1fr; } .org-hero img{ height:260px; } }
</style>

<section class="org-hero">
  <div>
    <h1>Muli Mekhanai Universitas Lampung</h1>
    <p>
      Muli Mekhanai Universitas Lampung merupakan organisasi representatif mahasiswa
      yang berperan sebagai duta budaya, penggerak nilai, dan wajah resmi Universitas Lampung.
    </p>
  </div>
  <img src="assets/img/mmu.jpg" alt="Muli Mekhanai Universitas Lampung">
</section>

<section class="profil-page">
  <h2>Struktur & Personil</h2>
  <div class="profil-list">
  <?php
  $query = mysqli_query($conn,"SELECT * FROM profil ORDER BY id ASC");
  while($p = mysqli_fetch_assoc($query)){
      $fotoPath = "uploads/profil/".$p['foto'];
      // Cek file ada & bisa diakses, pakai default jika tidak
      if(!empty($p['foto']) && file_exists($fotoPath)){
          $fotoProfil = $fotoPath;
      } else {
          $fotoProfil = "assets/img/default-profil.jpg";
      }
  ?>
    <a href="detail-profil.php?id=<?= $p['id'] ?>" class="profil-item">
      <img src="<?= $fotoProfil ?>" alt="<?= htmlspecialchars($p['nama']) ?>">
      <div class="profil-content">
        <h3><?= htmlspecialchars($p['nama']) ?></h3>
        <div class="profil-jabatan"><?= htmlspecialchars($p['jabatan']) ?></div>
        <p><?= nl2br(htmlspecialchars(substr($p['deskripsi'],0,100))) ?>...</p>
      </div>
    </a>
  <?php } ?>
  </div>
</section>

</main>

<?php include 'includes/footer.php'; ?>
