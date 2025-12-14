<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['username']) && isset($_POST['password'])) {
    
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek User
    $data = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($data);

    if ($cek > 0) {
        $row = mysqli_fetch_assoc($data);

        $_SESSION['username'] = $username;
        $_SESSION['role'] = $row['role'];
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
        $_SESSION['status'] = "login";

        // REDIRECT (Sesuai Struktur Folder)
        if ($row['role'] == "admin") {
            header("location:../admin/Dashboard.php"); // Huruf D besar
        } else if ($row['role'] == "user") {
            header("location:../siswa/home.php"); // Pastikan folder siswa/home.php ada
        } else {
            header("location:../login.php?pesan=gagal");
        }
    } else {
        header("location:../login.php?pesan=gagal");
    }
} else {
    header("location:../login.php");
}
?>