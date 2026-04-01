<?php
$conn = mysqli_connect("localhost", "root", "", "db_mahasiswa_jwp");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>