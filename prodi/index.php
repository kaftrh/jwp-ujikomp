<?php
session_start();
// Pastikan path koneksi bener. Karena prodi/index.php ada di dalam folder, 
// kita harus naik satu tingkat (../)
if (file_exists('../koneksi.php')) {
    include '../koneksi.php';
} else {
    die("Not Connected!");
}

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Program Studi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .header-green { background: #1dd1a1; color: white; padding: 40px 0; border-radius: 0 0 30px 30px; }
        .card-custom { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); margin-top: -30px; background: white; }
    </style>
</head>
<body>

<div class="header-green shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-0"><i class="fas fa-university me-2"></i> Data Program Studi</h3>
            <p class="mb-0 opacity-75">Manajemen daftar prodi dan kaitan jurusan</p>
        </div>
        <a href="tambah.php" class="btn btn-light fw-bold text-success shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-plus-circle me-1"></i> Tambah Prodi
        </a>
    </div>
</div>

<div class="container">
    <div class="card card-custom p-0 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="text-center">
                        <th class="py-3">No</th>
                        <th class="py-3 text-start">Nama Prodi</th>
                        <th class="py-3 text-start">Jurusan</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // KITA CEK QUERY-NYA DISINI
                    $query = "SELECT prodi.*, jurusan.nama_jurusan 
                              FROM prodi 
                              INNER JOIN jurusan ON prodi.jurusan_id = jurusan.id";
                    
                    $data = mysqli_query($conn, $query);

                    // Kalau query-nya gagal, kita keluarin pesan error biar gak putih doang
                    if (!$data) {
                        echo "<tr><td colspan='4' class='text-center p-4 text-danger'>
                                <strong>Gagal narik data!</strong><br>
                                Error: " . mysqli_error($conn) . "
                              </td></tr>";
                    } elseif (mysqli_num_rows($data) > 0) {
                        while ($d = mysqli_fetch_assoc($data)) {
                    ?>
                        <tr class="text-center">
                            <td><?= $no++ ?></td>
                            <td class="text-start fw-bold"><?= $d['nama_prodi'] ?></td>
                            <td class="text-start text-muted"><?= $d['nama_jurusan'] ?></td>
                            <td>
                                <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm text-white"><i class="fas fa-edit"></i></a>
                                <a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center p-5 text-muted'>Belum ada data prodi. Silakan tambah data dulu ya!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="text-center pb-5">
        <a href="../dashboard.php" class="text-secondary text-decoration-none small fw-bold">← Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>