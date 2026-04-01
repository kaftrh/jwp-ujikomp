<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Akademik - Modern Green</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f0fff4;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .custom-nav {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            padding: 1.2rem 2rem;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.15);
        }

        .container-main {
            flex: 1; 
            padding-top: 50px;
            padding-bottom: 50px;
        }

        .menu-card {
            border: none;
            border-radius: 30px;
            transition: all 0.4s ease;
            background: #ffffff;
            padding: 50px 30px; 
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.05);
        }

        .menu-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.12) !important;
        }

        .icon-wrapper {
            width: 85px;
            height: 85px;
            line-height: 85px;
            border-radius: 50%;
            margin: 0 auto 30px;
            font-size: 32px;
            color: white;
            background: #10b981;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.2);
        }

        .bg-green-solid { background: #10b981; }

        .btn-custom {
            background-color: #10b981;
            border: none;
            color: white;
            border-radius: 15px;
            padding: 12px;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 20px;
        }

        .btn-custom:hover {
            background-color: #059669;
            color: white;
            box-shadow: 0 5px 15px rgba(5, 150, 105, 0.3);
        }

        .logout-section {
            padding-bottom: 60px;
        }

        .btn-logout {
            color: #059669;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-logout:hover {
            color: #ef4444;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>

<nav class="navbar custom-nav">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold text-white"><i class="fas fa-leaf me-2"></i> PANEL AKADEMIK</span>
        <div class="d-flex align-items-center text-white">
            <span class="me-3 small opacity-90">Halo, <strong><?php echo $_SESSION['user']; ?></strong>!</span>
            <div class="rounded-circle bg-white d-flex justify-content-center align-items-center" style="width: 45px; height: 45px; color: #10b981;">
                <i class="fas fa-user-graduate"></i>
            </div>
        </div>
    </div>
</nav>

<div class="container container-main">
    <div class="row g-4 justify-content-center">

        <div class="col-md-3">
            <div class="card menu-card text-center">
                <div>
                    <div class="icon-wrapper bg-green-solid">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Mahasiswa</h5>
                    <p class="text-muted small">Kelola data & profil</p>
                </div>
                <a href="mahasiswa/index.php" class="btn btn-custom w-100 shadow-sm">Buka</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card menu-card text-center">
                <div>
                    <div class="icon-wrapper bg-green-solid">
                        <i class="fas fa-university"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Prodi</h5>
                    <p class="text-muted small">Update info program studi</p>
                </div>
                <a href="prodi/index.php" class="btn btn-custom w-100 shadow-sm">Buka</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card menu-card text-center">
                <div>
                    <div class="icon-wrapper bg-green-solid">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Jurusan</h5>
                    <p class="text-muted small">Kelola master data jurusan</p>
                </div>
                <a href="jurusan/index.php" class="btn btn-custom w-100 shadow-sm">Buka</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card menu-card text-center">
                <div>
                    <div class="icon-wrapper bg-green-solid">
                        <i class="fas fa-user-lock"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Keamanan</h5>
                    <p class="text-muted small">Ubah sandi profil</p>
                </div>
                <a href="ubah_password.php" class="btn btn-custom w-100 shadow-sm">Buka</a>
            </div>
        </div>

    </div>
</div>

<div class="logout-section text-center">
    <hr class="w-25 mx-auto mb-4" style="opacity: 0.1; border-top: 2px solid #10b981;">
    <a href="logout.php" class="btn-logout">
        <i class="fas fa-sign-out-alt me-2"></i> LOGOUT SISTEM
    </a>
</div>

</body>
</html>