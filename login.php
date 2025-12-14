<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Major Selection</title>

    <!-- Font Google & Icon -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Panggil CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-page">

    <div class="login-container">
        <!-- Panel Kiri: Gambar/Info -->
        <div class="left-panel">
            <h1 class="brand-title">Smart Major</h1>
            <p class="brand-subtitle">Temukan Jurusan Masa Depanmu</p>

            <!-- SVG Ilustrasi -->
            <svg class="illustration" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <circle cx="100" cy="100" r="80" fill="rgba(255,255,255,0.2)" />
                <path fill="#ffffff" d="M100,60 L160,90 L160,150 L100,120 L40,150 L40,90 Z" opacity="0.9" />
                <path fill="#f5a623" d="M40,90 L100,120 L100,125 L40,95 Z" />
                <path fill="#333" d="M100,40 L150,65 L100,90 L50,65 Z" />
                <path fill="#333" d="M140,68 L140,100" stroke="#333" stroke-width="3" />
                <circle cx="140" cy="100" r="5" fill="#f5a623" />
            </svg>

            <p style="margin-top: 20px; font-size: 0.8rem; opacity: 0.8;">
                Sistem Pakar Penjurusan Siswa SMA<br>
                Berbasis Minat & Bakat
            </p>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="right-panel">
            <div class="form-header">
                <h2>Selamat Datang!</h2>
                <p>Silakan login untuk memulai tes.</p>
            </div>

            <!-- Pesan Notifikasi Error -->
            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "gagal"){
                    echo "<div class='alert-box alert-error'>Username atau Password salah!</div>";
                } else if($_GET['pesan'] == "logout"){
                    echo "<div class='alert-box alert-success'>Anda telah berhasil logout</div>";
                } else if($_GET['pesan'] == "belum_login"){
                    echo "<div class='alert-box alert-error'>Silakan login dulu!</div>";
                }
            }
            ?>

            <!-- Form Action Mengarah ke Backend -->
            <form action="backend/loginProses.php" method="POST">

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <!-- Input Username -->
                    <input type="text" name="username" id="username" placeholder="Username / NISN" required
                        autocomplete="off">
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <!-- Input Password -->
                    <input type="password" name="password" id="password" placeholder="Password" required>
                </div>

                <button type="submit" class="btn-login">
                    MASUK SEKARANG <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </button>

            </form>

            <div class="footer-link">
                <p>Lupa password? <a href="#">Hubungi Admin</a></p>
            </div>
        </div>
    </div>

</body>

</html>