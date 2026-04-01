<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$userid_session = $_SESSION['user']; 

if (isset($_POST['update'])) {
    $pass_lama = $_POST['pass_lama'];
    $pass_baru = $_POST['pass_baru'];

    // 1. Cari data user di database
    $query = mysqli_query($conn, "SELECT * FROM user WHERE userid='$userid_session' OR nama='$userid_session'");
    $data = mysqli_fetch_assoc($query);

    // 2. Verifikasi password lama (enkripsi)
    if ($data && password_verify($pass_lama, $data['pass'])) {
        
        // 3. Hash password baru sebelum disimpan (Keamanan Standar)
        $password_aman = password_hash($pass_baru, PASSWORD_DEFAULT);
        
        // 4. Update ke database
        $update = mysqli_query($conn, "UPDATE user SET pass='$password_aman' WHERE userid='$userid_session' OR nama='$userid_session'");

        if($update) {
            echo "<script>
                    alert('Password berhasil diubah! Silakan login kembali.');
                    window.location='logout.php';
                  </script>";
            exit();
        }
    } else {
        $error = "Password lama salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keamanan Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #f0fff4; 
            font-family: 'Poppins', sans-serif; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Header Hijau Atas Tetap */
        .header-green { 
            background: #1dd1a1; 
            color: white; 
            padding: 50px 0; 
            border-radius: 0 0 40px 40px; 
        }

        .card-custom { 
            border: none; 
            border-radius: 25px; 
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.1); 
            margin-top: -40px; 
            background: white; 
            padding: 35px;
        }
        
        /* Tombol Hijau Emerald */
        .btn-update { 
            background-color: #10b981; 
            border: none; 
            color: white; 
            padding: 14px; 
            border-radius: 15px; 
            transition: 0.3s;
            letter-spacing: 1px;
        }
        .btn-update:hover { 
            background-color: #059669; 
            transform: translateY(-2px); 
            box-shadow: 0 8px 15px rgba(16, 185, 129, 0.2);
            color: white; 
        }
        
        .form-control { 
            border-radius: 12px; 
            border: 1px solid #d1fae5; 
            padding: 12px;
            background-color: #f9fbf9;
        }

        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.1);
        }
        
        /* Navigasi Bawah (Diturunkan Banget) */
        .footer-nav { 
            margin-top: auto; 
            padding: 80px 0 50px 0; 
            text-align: center; 
        }

        .link-back {
            color: #10b981;
            text-decoration: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .link-back:hover {
            color: #059669;
            letter-spacing: 1.5px;
        }
    </style>
</head>
<body>

<div class="header-green text-center">
    <h3 class="fw-bold">Keamanan Akun</h3>
    <p class="opacity-75">Ganti password kamu secara berkala demi keamanan</p>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-custom">
                <?php if (isset($error)) echo "<div class='alert alert-danger small border-0 mb-4' style='background-color: #fff5f5; color: #c53030;'> <i class='fas fa-exclamation-circle me-2'></i> $error</div>"; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary text-uppercase" style="letter-spacing: 1px;">Password Lama</label>
                        <input type="password" name="pass_lama" class="form-control" placeholder="Masukkan password saat ini" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary text-uppercase" style="letter-spacing: 1px;">Password Baru</label>
                        <input type="password" name="pass_baru" class="form-control" placeholder="Minimal 5 karakter" required minlength="5">
                    </div>
                    <button type="submit" name="update" class="btn btn-update w-100 fw-bold shadow-sm">
                        <i class="fas fa-key me-2"></i> UPDATE PASSWORD
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="footer-nav">
    <hr class="w-25 mx-auto mb-4" style="opacity: 0.1; border-top: 1px solid #10b981;">
    <a href="dashboard.php" class="link-back">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
    </a>
</div>

</body>
</html>