<?php
include '../config/database.php';
$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM profil WHERE id=$id");
header("Location: dashboard-admin.php");
