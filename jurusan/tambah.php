<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];

    mysqli_query($conn, "INSERT INTO jurusan (nama_jurusan) VALUES ('$nama')");
    header("Location: index.php");
}
?>

<h2>Tambah Jurusan</h2>

<form method="POST">
    Nama Jurusan: <input type="text" name="nama"><br><br>
    <button name="simpan">Simpan</button>
</form>