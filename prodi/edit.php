<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM prodi WHERE id=$id"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn, "UPDATE prodi SET 
        nama_prodi='$nama',
        jurusan_id='$jurusan'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<h2>Edit Prodi</h2>

<form method="POST">
    Nama Prodi: <input type="text" name="nama" value="<?= $data['nama_prodi'] ?>"><br><br>

    Jurusan:
    <select name="jurusan">
        <?php
        $j = mysqli_query($conn, "SELECT * FROM jurusan");
        while ($jr = mysqli_fetch_assoc($j)) {
            $selected = ($jr['id'] == $data['jurusan_id']) ? "selected" : "";
            echo "<option value='$jr[id]' $selected>$jr[nama_jurusan]</option>";
        }
        ?>
    </select><br><br>

    <button name="update">Update</button>
</form>