<?php
include '../koneksi.php';

// Proses simpan data (Logika ditaruh di atas agar satu file)
if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    // Pastikan nama tabel 'mahasiswa' dan kolom 'prodi_id' sudah sesuai di database kamu
    $query = "INSERT INTO mahasiswa (nim, nama, prodi_id) VALUES ('$nim', '$nama', '$prodi')";
    $insert = mysqli_query($conn, $query);

    if ($insert) {
        echo "<script>
                alert('Data Mahasiswa Berhasil Ditambah!');
                window.location='index.php';
              </script>";
        exit();
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Emerald Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #f0fff4; 
            font-family: 'Poppins', sans-serif; 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-custom { 
            border: none; 
            border-radius: 25px; 
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.1); 
            background: white; 
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #636e72;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .form-control, .form-select { 
            border-radius: 12px; 
            border: 1px solid #d1fae5; 
            padding: 12px 15px;
            background-color: #f9fbf9;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.1);
            background-color: white;
        }

        .btn-simpan { 
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none; 
            color: white; 
            padding: 12px 25px; 
            border-radius: 12px; 
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-simpan:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
            color: white;
        }

        .btn-back {
            background-color: #f1f2f6;
            color: #636e72;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }

        .btn-back:hover {
            background-color: #dfe4ea;
            color: #2d3436;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card-custom">
                <h3 class="text-center fw-bold mb-4" style="color: #2d3436;">Tambah Data Mahasiswa</h3>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger small rounded-3"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Nomor Induk Mahasiswa (NIM)</label>
                        <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM Anda" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap Anda" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Pilih Program Studi</label>
                        <select name="prodi" class="form-select" required>
                            <option value="" selected disabled>-- Pilih Prodi --</option>
                            <?php
                            // Menarik semua 10 data prodi dari database
                            $p = mysqli_query($conn, "SELECT * FROM prodi");
                            while ($pr = mysqli_fetch_assoc($p)) {
                                // Mengambil ID prodi sebagai value dan Nama Prodi sebagai teks
                                echo "<option value='$pr[id]'>$pr[nama_prodi]</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="index.php" class="btn-back">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" name="simpan" class="btn btn-simpan">
                            Simpan Data <i class="fas fa-save ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>