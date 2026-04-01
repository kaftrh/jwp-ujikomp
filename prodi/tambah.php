<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn, "INSERT INTO prodi (nama_prodi, jurusan_id) 
    VALUES ('$nama','$jurusan')");

    header("Location: index.php");
}
?>

<h2>Tambah Prodi</h2>

<form method="POST">
    Nama Prodi: <input type="text" name="nama"><br><br>

    Jurusan:
    <select name="jurusan">
    <?php
    $j = mysqli_query($conn, "SELECT * FROM jurusan");
    while ($jr = mysqli_fetch_assoc($j)) {
        echo "<option value='".$jr['id']."'>".$jr['nama_jurusan']."</option>";
    }
    ?>
    </select>

    <button name="simpan">Simpan</button>
</form>