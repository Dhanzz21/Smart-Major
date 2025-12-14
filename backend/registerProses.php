<?php
// 1. Output Buffering: Mencegah error "Headers already sent" jika ada spasi tidak sengaja
ob_start();

// Aktifkan laporan error untuk debugging (Hapus baris ini saat sudah production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Cek keberadaan file koneksi
// Path: SMJOR/backend/regisProses.php -> mundur satu folder (../) -> config/koneksi.php
if (!file_exists('../config/koneksi.php')) {
    die("Error Fatal: File config/koneksi.php tidak ditemukan. Pastikan struktur folder SMJOR/config/koneksi.php benar.");
}

include '../config/koneksi.php';

// Cek koneksi database
if (!$koneksi) {
    die("Error Koneksi Database: " . mysqli_connect_error());
}

// Fungsi Redirect yang Lebih Kuat (PHP + JavaScript Fallback)
function redirect($url, $msg = "") {
    // Bersihkan buffer output sebelum redirect agar header bisa dikirim
    ob_end_clean();
    
    // 1. Coba Redirect Native PHP
    if (!headers_sent()) {
        header("Location: " . $url);
    } 
    
    // 2. Fallback JavaScript (Jika PHP gagal/stuck)
    // Berguna jika server "lambat" atau header tertahan
    echo "<script type='text/javascript'>";
    echo "window.location.href='$url';";
    echo "</script>";
    
    // 3. Fallback Meta Refresh (HTML)
    echo "<noscript>";
    echo "<meta http-equiv='refresh' content='0;url=$url' />";
    echo "</noscript>";
    
    // Hentikan eksekusi script segera
    exit();
}

if (isset($_POST['nama_lengkap'])) {
    
    // Tangkap data dan amankan
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password     = mysqli_real_escape_string($koneksi, $_POST['password']);
    $konfirmasi   = mysqli_real_escape_string($koneksi, $_POST['konfirmasi_password']);
    
    $role = "user"; 

    // 1. Validasi Password
    if ($password !== $konfirmasi) {
        // Redirect ke register.php (root)
        redirect("../register.php?pesan=password_beda");
    }

    // 2. Validasi Username
    $query_cek = "SELECT * FROM users WHERE username = '$username'";
    $cek_username = mysqli_query($koneksi, $query_cek);

    if (!$cek_username) {
        die("Query Error (Cek Username): " . mysqli_error($koneksi));
    }

    if (mysqli_num_rows($cek_username) > 0) {
        // Redirect ke register.php (root)
        redirect("../register.php?pesan=username_ada");
    }

    // 3. Simpan Data
    $query_simpan = "INSERT INTO users (username, password, nama_lengkap, role) VALUES ('$username', '$password', '$nama_lengkap', '$role')";

    if (mysqli_query($koneksi, $query_simpan)) {
        // SUKSES: Redirect ke login.php (root)
        redirect("../login.php?pesan=daftar_sukses");
    } else {
        // GAGAL SQL
        die("Gagal Mendaftar (Error SQL): " . mysqli_error($koneksi));
    }

} else {
    // Akses Tanpa Submit: Redirect ke register.php (root)
    redirect("../register.php");
}

// Flush buffer di akhir (jika script sampai sini tanpa exit)
ob_end_flush();
?>