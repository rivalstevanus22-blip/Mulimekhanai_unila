<?php
$conn = mysqli_connect("localhost", "root", "", "mmu");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
