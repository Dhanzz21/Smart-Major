<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Smart Major</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-page">

    <div class="login-container" style="height: auto; min-height: 600px;">

        <!-- Panel Kiri -->
        <div class="left-panel">
            <h1 class="brand-title">Bergabunglah</h1>
            <p class="brand-subtitle">Mulai Perjalanan Karirmu Disini</p>

            <svg class="illustration" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <circle cx="100" cy="100" r="80" fill="rgba(255,255,255,0.2)" />
                <!-- Ikon User Plus -->
                <path fill="#ffffff"
                    d="M80,60 C91,60 100,69 100,80 C100,91 91,100 80,100 C69,100 60,91 60,80 C60,69 69,60 80,60 Z M80,110 C106,110 130,123 130,150 L30,150 C30,123 54,110 80,110 Z"
                    opacity="0.9" />
                <path fill="#f5a623"
                    d="M130,70 L130,90 L110,90 L110,100 L130,100 L130,120 L140,120 L140,100 L160,100 L160,90 L140,90 L140,70 Z" />
            </svg>

            <p style="margin-top: 20px; font-size: 0.8rem; opacity: 0.8;">
                Sudah punya akun? <br>
                <a href="login.php" style="color: white; font-weight: bold; text-decoration: underline;">Login
                    Disini</a>
            </p>
        </div>

        <!-- Panel Kanan (Form) -->
        <div class="right-panel">
            <div class="form-header">
                <h2>Registrasi Siswa</h2>
                <p>Isi data diri untuk membuat akun baru.</p>
            </div>

            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "password_beda"){
                    echo "<div class='alert-box alert-error'>Konfirmasi password tidak sesuai!</div>";
                } else if($_GET['pesan'] == "username_ada"){
                    echo "<div class='alert-box alert-error'>Username sudah digunakan.</div>";
                } else if($_GET['pesan'] == "gagal"){
                    echo "<div class='alert-box alert-error'>Gagal mendaftar. Coba lagi.</div>";
                }
            }
            ?>

            <!-- PERBAIKAN: Action mengarah ke backend/regisProses.php -->
            <form action="backend/regisProses.php" method="POST">

                <div class="input-group">
                    <i class="fas fa-id-card"></i>
                    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required autocomplete="off">
                </div>

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username / NISN" required autocomplete="off">
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-check-circle"></i>
                    <input type="password" name="konfirmasi_password" placeholder="Ulangi Password" required>
                </div>

                <button type="submit" class="btn-login">
                    DAFTAR AKUN <i class="fas fa-user-plus" style="margin-left: 8px;"></i>
                </button>

            </form>
        </div>
    </div>

</body>

</html>