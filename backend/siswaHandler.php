<?php
session_start();
include '../config/koneksi.php';

// Cek akses admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit();
}

// 1. PROSES EDIT USER
if (isset($_POST['edit_user'])) {
    $id_user = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $user    = mysqli_real_escape_string($koneksi, $_POST['username']);

    // Cek username kembar (kecuali punya sendiri)
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user' AND id_user != '$id_user'");
    if(mysqli_num_rows($cek) > 0){
        header("location:../admin/data_siswa.php?pesan=username_ada");
        exit();
    }

    $query = "UPDATE users SET nama_lengkap='$nama', username='$user' WHERE id_user='$id_user'";
    if(mysqli_query($koneksi, $query)){
        header("location:../admin/data_siswa.php?pesan=update_sukses");
    } else {
        header("location:../admin/data_siswa.php?pesan=gagal");
    }
}

// 2. PROSES RESET PASSWORD
if (isset($_POST['reset_password'])) {
    $id_user  = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password_baru']);
    
    // Update password langsung (tanpa hash sesuai request awal, jika mau hash pakai password_hash)
    $query = "UPDATE users SET password='$password' WHERE id_user='$id_user'";
    
    if(mysqli_query($koneksi, $query)){
        header("location:../admin/data_siswa.php?pesan=reset_sukses");
    } else {
        header("location:../admin/data_siswa.php?pesan=gagal");
    }
}

// 3. PROSES HAPUS USER
if (isset($_POST['hapus_user'])) {
    $id_user = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    
    // Hapus user (Riwayat akan ikut terhapus otomatis jika settingan database ON DELETE CASCADE)
    // Jika tidak cascade, hapus manual riwayatnya dulu
    mysqli_query($koneksi, "DELETE FROM riwayat_konsultasi WHERE id_user='$id_user'");
    $query = "DELETE FROM users WHERE id_user='$id_user'";

    if(mysqli_query($koneksi, $query)){
        header("location:../admin/data_siswa.php?pesan=hapus_sukses");
    } else {
        header("location:../admin/data_siswa.php?pesan=gagal");
    }
}
?>