<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = $_POST['userid'];
    $pass = $_POST['pass'];

    $query = mysqli_query($conn, "SELECT * FROM user WHERE userid='$user'");
    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($pass, $data['pass'])) {
        $_SESSION['user'] = $data['nama'];
        $_SESSION['userid'] = $data['userid'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Login gagal! Periksa kembali User ID & Password.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Panel Akademik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f0fff4; 
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-card {
            border: none;
            border-radius: 30px;
            background: white;
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.1);
            overflow: hidden;
            width: 380px;
        }

        .login-header {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            padding: 45px 20px;
            color: white;
            text-align: center;
        }

        .login-header i {
            font-size: 55px;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .form-section {
            padding: 40px;
        }

        .form-control {
            border-radius: 15px;
            padding: 12px 18px;
            border: 1px solid #d1fae5;
            background-color: #f9fbf9;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.1);
            background-color: white;
        }

        .btn-login {
            background: #10b981;
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-weight: 600;
            color: white;
            transition: 0.3s;
            margin-top: 10px;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.2);
        }

        .alert-custom {
            background-color: #fff5f5;
            border: 1px solid #feb2b2;
            color: #c53030;
            border-radius: 12px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="login-card shadow">
    <div class="login-header">
    <i class="fas fa-user-circle"></i> 
    <h4 class="fw-bold mb-0">Selamat Datang</h4>
    <p class="small mb-0 opacity-75">Sistem Informasi Akademik</p>
</div>

    <div class="form-section">
        <?php if (isset($error)) { ?>
            <div class="alert alert-custom text-center mb-4 shadow-sm">
                <i class="fas fa-circle-exclamation me-2"></i> <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary text-uppercase" style="letter-spacing: 1px;">User ID</label>
                <input type="text" name="userid" class="form-control" placeholder="Masukkan ID Anda" required>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary text-uppercase" style="letter-spacing: 1px;">Password</label>
                <input type="password" name="pass" class="form-control" placeholder="Masukkan password Anda" required>
            </div>

            <button type="submit" name="login" class="btn btn-login w-100 shadow-sm text-uppercase">
                Masuk Sekarang <i class="fas fa-arrow-right-to-bracket ms-2"></i>
            </button>
        </form>
    </div>
</div>

</body>
</html>