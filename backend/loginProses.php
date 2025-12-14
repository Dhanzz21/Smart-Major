<?php
// Mengaktifkan session php
session_start();

// Menghubungkan dengan koneksi database
include '../config/koneksi.php';

// Menangkap data yang dikirim dari form
if (isset($_POST['username']) && isset($_POST['password'])) {
    
    // Mencegah SQL Injection sederhana
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Seleksi data user dengan username dan password yang sesuai
    // Catatan: Untuk produksi, gunakan password_hash() dan password_verify()
    $data = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");

    // Menghitung jumlah data yang ditemukan
    $cek = mysqli_num_rows($data);

    if ($cek > 0) {
        $row = mysqli_fetch_assoc($data);

        // Menyimpan data user ke dalam session
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $row['role'];
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
        $_SESSION['status'] = "login";

        // Cek level user
        if ($row['role'] == "admin") {
            // Alihkan ke halaman dashboard admin
            header("location:../admin/Dashboard.php");
        } else if ($row['role'] == "user") {
            // Alihkan ke halaman siswa/user
            header("location:siswa/home.php");
        } else {
            // Jika role tidak dikenali
            header("location:login.php?pesan=gagal");
        }
    } else {
        // Jika data tidak ditemukan, kembalikan ke login dengan pesan gagal
        header("location:login.php?pesan=gagal");
    }
} else {
    // Jika akses langsung ke file ini tanpa submit form
    header("location:login.php");
}
?>