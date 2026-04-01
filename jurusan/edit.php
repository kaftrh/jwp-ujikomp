<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jurusan WHERE id=$id"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];

    mysqli_query($conn, "UPDATE jurusan SET nama_jurusan='$nama' WHERE id=$id");
    header("Location: index.php");
}
?>

<h2>Edit Jurusan</h2>

<form method="POST">
    <input type="text" name="nama" value="<?= $data['nama_jurusan'] ?>"><br><br>
    <button name="update">Update</button>
</form>