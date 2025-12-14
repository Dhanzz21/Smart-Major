<?php
session_start();
// Cek Login & Role
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("location:../login.php?pesan=belum_login");
    exit();
}
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Path CSS Mundur satu folder -->
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="admin-page">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-graduation-cap"></i>
            <span>SmartMajor</span>
        </div>
        <ul class="nav-links">
            <!-- Link Dashboard (Aktif) -->
            <li>
                <a href="Dashboard.php" class="active">
                    <i class="fas fa-home"></i> <span>Dashboard</span>
                </a>
            </li>
            <!-- Link Data Siswa (Diarahkan ke data_siswa.php) -->
            <li>
                <a href="dataSiswa.php">
                    <i class="fas fa-users"></i> <span>Data Siswa</span>
                </a>
            </li>
            <!-- Link Logout -->
            <li>
                <a href="../backend/logout.php" onclick="return confirm('Yakin Keluar?')">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="top-bar">
            <h2>Dashboard</h2>
            <div class="user-info">Halo, <?php echo $_SESSION['nama_lengkap']; ?> (Admin)</div>
        </div>

        <!-- Tabel Ringkasan (Opsional, jika ingin tetap ada di dashboard) -->
        <div class="table-container">
            <h3 class="section-title">Riwayat Konsultasi Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Rumpun</th>
                        <th>Jurusan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Limit 5 data terbaru saja untuk dashboard
                    $query = mysqli_query($koneksi, "SELECT u.nama_lengkap, r.* FROM riwayat_konsultasi r JOIN users u ON r.id_user = u.id_user ORDER BY r.tanggal_konsultasi DESC LIMIT 5");
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)){
                        // Logika Badge Warna Dashboard
                        $jurusan = $row['hasil_jurusan'];
                        $badgeClass = 'badge-social'; 
                        if(strpos($jurusan, 'Teknik') !== false || strpos($jurusan, 'Komputer') !== false) { $badgeClass = 'badge-tech'; } 
                        elseif(strpos($jurusan, 'Dokter') !== false || strpos($jurusan, 'Gizi') !== false) { $badgeClass = 'badge-health'; }
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_konsultasi'])); ?></td>
                        <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                        <td><?php echo $row['kualifikasi_rumpun']; ?></td>
                        <td><span class="badge <?php echo $badgeClass; ?>"><?php echo $row['hasil_jurusan']; ?></span>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <!-- Tombol Lihat Semua -->
            <div style="margin-top: 15px; text-align: right;">
                <a href="data_siswa.php" style="text-decoration: none; color: #4a90e2; font-weight: 600;">Lihat
                    Selengkapnya &rarr;</a>
            </div>
        </div>
    </div>
</body>

</html>