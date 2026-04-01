<?php
include '../koneksi.php';
session_start();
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
    <title>Sistem Informasi - Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
        }
        .header-section {
            background: linear-gradient(135deg, #1dd1a1 0%, #1dd1a1 100%);
            color: white;
            padding: 30px 0;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }
        .table thead {
            background-color: #1dd1a1;
            color: white;
            border: none;
        }
        .btn-action {
            border-radius: 10px;
            padding: 5px 15px;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-add {
            background-color: #ffffff;
            color: #1dd1a1;
            font-weight: 600;
            border-radius: 12px;
            transition: 0.3s;
        }
        .btn-add:hover {
            background-color: #f8f9fa;
            transform: scale(1.05);
            color: #;
        }
        /* Custom Table Hover */
        .table-hover tbody tr:hover {
            background-color: rgba(108, 92, 231, 0.05);
            transition: 0.3s;
        }
    </style>
</head>
<body>

<div class="header-section shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-0"><i class="fas fa-user-graduate me-2"></i> Data Mahasiswa</h3>
            <p class="mb-0 opacity-75">Kelola informasi seluruh mahasiswa aktif</p>
        </div>
        <a href="tambah.php" class="btn btn-add shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> Tambah Mahasiswa
        </a>
    </div>
</div>

<div class="container">
    <div class="card shadow-sm mb-4">
        <div class="card-body p-0"> <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: #1dd1a1; color: white;">
                        <tr class="text-center">
                            <th class="py-3">No</th>
                            <th class="py-3">NIM</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3">Program Studi</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($conn, "
                        SELECT mahasiswa.*, prodi.nama_prodi 
                        FROM mahasiswa 
                        JOIN prodi ON mahasiswa.prodi_id = prodi.id
                    ");

                    while ($d = mysqli_fetch_assoc($data)) {
                    ?>
                        <tr class="text-center">
                            <td><span class="badge bg-light text-dark rounded-circle p-2"><?= $no++ ?></span></td>
                            <td class="fw-bold text-secondary"><?= $d['nim'] ?></td>
                            <td class="text-start ps-4"><?= $d['nama'] ?></td>
                            <td><span class="badge bg-soft-primary" style="background: #eef2ff; color: #059669;"><?= $d['nama_prodi'] ?></span></td>
                            <td>
                                <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-action text-white">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="hapus.php?id=<?= $d['id'] ?>" 
                                   class="btn btn-danger btn-action"
                                   onclick="return confirm('Yakin mau hapus data ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mb-5 text-center text-md-start">
        <a href="../dashboard.php" class="text-decoration-none fw-bold text-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

</body>
</html>