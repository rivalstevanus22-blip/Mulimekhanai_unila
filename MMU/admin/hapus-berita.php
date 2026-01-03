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

// AMBIL DATA BERITA
$q = mysqli_query($conn,"SELECT foto FROM berita WHERE id=$id");
$d = mysqli_fetch_assoc($q);

if($d){
  // HAPUS FILE FOTO (JIKA ADA)
  if(!empty($d['foto']) && file_exists("../uploads/berita/".$d['foto'])){
    unlink("../uploads/berita/".$d['foto']);
  }

  // HAPUS DATA BERITA
  mysqli_query($conn,"DELETE FROM berita WHERE id=$id");
}

// REDIRECT KEMBALI
header("Location: dashboard-admin.php");
exit;
