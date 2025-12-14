<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Major</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-page">

    <div class="login-container">
        <!-- Panel Kiri -->
        <div class="left-panel">
            <h1 class="brand-title">Smart Major</h1>
            <p class="brand-subtitle">Temukan Jurusan Masa Depanmu</p>
            <!-- SVG Ilustrasi -->
            <svg class="illustration" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <circle cx="100" cy="100" r="80" fill="rgba(255,255,255,0.2)" />
                <path fill="#ffffff" d="M100,60 L160,90 L160,150 L100,120 L40,150 L40,90 Z" opacity="0.9" />
                <path fill="#f5a623" d="M40,90 L100,120 L100,125 L40,95 Z" />
                <path fill="#333" d="M100,40 L150,65 L100,90 L50,65 Z" />
                <circle cx="140" cy="100" r="5" fill="#f5a623" />
            </svg>
        </div>

        <!-- Panel Kanan -->
        <div class="right-panel">
            <div class="form-header">
                <h2>Selamat Datang!</h2>
                <p>Silakan login untuk memulai tes.</p>
            </div>

            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "gagal"){
                    echo "<div class='alert-box alert-error'>Username atau Password salah!</div>";
                } else if($_GET['pesan'] == "logout"){
                    echo "<div class='alert-box alert-success'>Berhasil Logout.</div>";
                } else if($_GET['pesan'] == "belum_login"){
                    echo "<div class='alert-box alert-error'>Silakan Login Dulu.</div>";
                } else if($_GET['pesan'] == "daftar_sukses"){
                    echo "<div class='alert-box alert-success'>Pendaftaran Berhasil! Silakan Login.</div>";
                }
            }
            ?>

            <form action="backend/loginProses.php" method="POST">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required autocomplete="off">
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-login">
                    MASUK SEKARANG <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </button>
            </form>

            <div class="footer-link">
                <p style="margin-bottom: 5px;">Belum punya akun? <a href="register.php" style="font-weight: 600;">Daftar
                        Disini</a></p>
                <p style="font-size: 0.8rem;">Lupa password? <a href="#">Hubungi Admin</a></p>
            </div>
        </div>
    </div>
</body>

</html>