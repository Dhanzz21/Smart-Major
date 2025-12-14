<?php
session_start();

// Hapus semua session
session_destroy();

// Alihkan kembali ke halaman login (keluar dari folder backend)
header("location:../login.php?pesan=logout");
?>