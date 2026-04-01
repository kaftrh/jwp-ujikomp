<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id"));

if (isset($_POST['update'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    mysqli_query($conn, "UPDATE mahasiswa SET 
        nim='$nim',
        nama='$nama',
        prodi_id='$prodi'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width: 500px;">
        <div class="card-body">

            <h3 class="text-center mb-4">Edit Mahasiswa</h3>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" 
                           value="<?= $data['nim'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" 
                           value="<?= $data['nama'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prodi</label>
                    <select name="prodi" class="form-select" required>
                        <?php
                        $p = mysqli_query($conn, "SELECT * FROM prodi");
                        while ($pr = mysqli_fetch_assoc($p)) {
                            $selected = ($pr['id'] == $data['prodi_id']) ? "selected" : "";
                            echo "<option value='$pr[id]' $selected>$pr[nama_prodi]</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" name="update" class="btn btn-success">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>