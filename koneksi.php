<?php
$koneksi = mysqli_connect("localhost", "root", "", "perjalanan_dinas");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>