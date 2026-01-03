<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>MMU | Muli Mekhanai Universitas Lampung</title>

<link href="https://fonts.googleapis.com/css2?family=Satisfy&display=swap" rel="stylesheet">

<style>
/* ================= RESET ================= */
*{margin:0;padding:0;box-sizing:border-box}
body{
  font-family:"Segoe UI",Arial,sans-serif;
  background:#eef2f7;
  color:#1f2937;
}

/* ======================================================
   SPLASH SCREEN
====================================================== */
#splash{
  position:fixed;inset:0;
  background:radial-gradient(circle at top,#004aad,#002f6c 60%,#001b40);
  z-index:9999;
}
#splash::before,#splash::after{
  content:"";position:absolute;
  width:120%;height:120%;
  background:rgba(255,255,255,.05);
  border-radius:45%;
  animation:waveMove 8s ease-in-out infinite alternate;
}
#splash::before{top:-40%;left:-30%}
#splash::after{bottom:-45%;right:-35%;animation-delay:2s}
@keyframes waveMove{
  from{transform:rotate(0) translateX(0)}
  to{transform:rotate(8deg) translateX(40px)}
}
.splash-content{
  height:100%;display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  color:#fff;text-align:center;
  opacity:0;
  animation:splashReveal 1.4s ease forwards;
  animation-delay:.8s;
}
@keyframes splashReveal{
  from{opacity:0;transform:scale(.92);filter:blur(10px)}
  to{opacity:1;transform:scale(1);filter:blur(0)}
}
.splash-content h1{
  font-family:'Satisfy',cursive;
  font-size:44px;letter-spacing:3px;
}
.splash-content p{
  font-size:14px;letter-spacing:3px;margin:20px 0;
}
.progress-wrap{width:200px;height:2px;background:rgba(255,255,255,.3)}
.progress-bar{
  width:0;height:100%;
  background:linear-gradient(90deg,transparent,#fff,transparent);
  animation:progressLoad 3s ease forwards;
}
@keyframes progressLoad{to{width:100%}}
body.loaded #splash{opacity:0;visibility:hidden;transition:1s}

/* ======================================================
   HEADER — SPLIT GLASS + CAHAYA BERJALAN
====================================================== */
header{
  position:relative;
  background:linear-gradient(135deg,#0b1d3a,#003a8f);
  padding:40px 0 60px;
  overflow:hidden;
}

header::after{
  content:"";
  position:absolute;
  width:520px;height:520px;
  background:rgba(255,255,255,.08);
  border-radius:50%;
  top:-220px;right:-220px;
  z-index:1;
}

header::before{
  content:"";
  position:absolute;
  inset:-200px;
  background:linear-gradient(
    120deg,
    transparent 45%,
    rgba(255,255,255,.22),
    transparent 55%
  );
  animation:lightRun 8s linear infinite;
  z-index:1;
}

@keyframes lightRun{
  from{transform:translateX(-70%) translateY(-70%)}
  to{transform:translateX(70%) translateY(70%)}
}

.header-wrap{
  max-width:1200px;
  margin:auto;
  padding:0 25px;
  display:grid;
  grid-template-columns:auto 1fr auto;
  align-items:center;
  gap:20px;
  position:relative;
  z-index:2;
}

/* LOGO CONTAINER */
.logo-container{
  display:flex;
  align-items:center;
  gap:15px;
}

/* LOGO BULAT */
.logo-container img{
  width:60px;
  height:60px;
  border-radius:50%;
  border:3px solid rgba(255,255,255,0.7);
  object-fit:cover;
}

/* BRAND */
.brand{color:#fff}
.brand h1{
  font-size:36px;
  font-weight:900;
  line-height:1.15;
}
.brand span{
  display:block;
  margin-top:6px;
  opacity:.9;
}

/* NAV GLASS */
.nav-glass{
  background:rgba(255,255,255,.14);
  backdrop-filter:blur(10px);
  padding:18px;
  border-radius:20px;
  display:flex;
  gap:12px;
}

/* MENU PILL */
.nav-glass a{
  background:rgba(255,255,255,.18);
  color:#fff;
  padding:14px 22px;
  border-radius:999px;
  font-weight:600;
  display:flex;
  align-items:center;
  gap:8px;
  transition:.3s;
}
.nav-glass a:hover{
  background:#fff;
  color:#003a8f;
  transform:translateY(-3px);
}

.icon{
  width:10px;height:10px;
  border-radius:50%;
  background:currentColor;
}

/* ======================================================
   MAIN
====================================================== */
main{
  max-width:1200px;
  margin:80px auto 40px;
  padding:30px;
  background:#fff;
  border-radius:14px;
  box-shadow:0 15px 35px rgba(0,0,0,.08);
}

/* RESPONSIVE */
@media(max-width:900px){
  .header-wrap{grid-template-columns:1fr}
  .nav-glass{flex-wrap:wrap;justify-content:center}
}
</style>
</head>

<body>

<!-- SPLASH -->
<div id="splash">
  <div class="splash-content">
    <h1>MULI MEKHANAI</h1>
    <p>UNIVERSITAS LAMPUNG</p>
    <div class="progress-wrap">
      <div class="progress-bar"></div>
    </div>
  </div>
</div>

<header>
  <div class="header-wrap">

    <!-- LOGO KIRI -->
    <div class="logo-container">
      <img src="images/unila.png" alt="Logo Universitas Lampung">
      <img src="images/mm.png" alt="Logo Muli Mekhanai">
    </div>

    <!-- BRAND -->
    <div class="brand">
      <h1>Muli Mekhanai<br>Universitas Lampung</h1>
      <span>Duta Budaya • Prestasi • Pengabdian</span>
    </div>

    <!-- NAV -->
    <nav class="nav-glass">
      <a href="index.php"><span class="icon"></span>Beranda</a>
      <a href="profil.php"><span class="icon"></span>Profil</a>
      <a href="berita.php"><span class="icon"></span>Berita</a>
      <a href="sosial.php"><span class="icon"></span>Sosial</a>
    </nav>

  </div>
</header>

<script>
window.addEventListener("load",()=>{
  setTimeout(()=>document.body.classList.add("loaded"),3200);
});
</script>

</body>
</html>
