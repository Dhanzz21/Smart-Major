<?php
session_start();

// 1. Cek apakah user sudah login dan role-nya admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    // Jika bukan admin, tendang balik ke login
    header("location:../login.php?pesan=belum_login");
    exit();
}

// 2. Hubungkan ke database (Naik satu folder ke root, lalu ke config)
include '../config/koneksi.php';

// Hitung Total Siswa (User)
$query_siswa = mysqli_query($koneksi, "SELECT count(*) as total FROM users WHERE role='user'");
$data_siswa = mysqli_fetch_assoc($query_siswa);

// Hitung Total Konsultasi
$query_test = mysqli_query($koneksi, "SELECT count(*) as total FROM riwayat_konsultasi");
$data_test = mysqli_fetch_assoc($query_test);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Smart Major</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Panggil CSS Admin -->
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-graduation-cap"></i>
            <span>SmartMajor</span>
        </div>
        <ul class="nav-links">
            <li>
                <a href="dashboard.php" class="active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-users"></i>
                    <span>Data Siswa</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-cogs"></i>
                    <span>Aturan Pakar</span>
                </a>
            </li>
            <li>
                <a href="../backend/logout.php" onclick="return confirm('Yakin ingin keluar?')">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">

        <!-- Header Atas -->
        <div class="top-bar">
            <h2>Overview</h2>
            <div class="user-info">
                Halo, <?php echo $_SESSION['nama_lengkap']; ?> (Admin)
                <i class="fas fa-user-circle fa-lg" style="margin-left: 10px;"></i>
            </div>
        </div>

        <!-- Kartu Statistik -->
        <div class="stats-grid">
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-info">
                    <h3><?php echo $data_siswa['total']; ?></h3>
                    <p>Total Siswa Terdaftar</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="card-info">
                    <h3><?php echo $data_test['total']; ?></h3>
                    <p>Total Tes Dilakukan</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="card-info">
                    <h3><?php echo date('d M Y'); ?></h3>
                    <p>Tanggal Hari Ini</p>
                </div>
            </div>
        </div>

        <!-- Tabel Laporan Hasil -->
        <div class="table-container">
            <h3 class="section-title">Laporan Hasil Konsultasi Siswa</h3>

            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Rumpun</th>
                        <th>Kluster</th>
                        <th>Hasil Rekomendasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Query Join untuk mengambil nama user dan hasil tesnya
                    $query = "SELECT u.nama_lengkap, r.* FROM riwayat_konsultasi r 
                              JOIN users u ON r.id_user = u.id_user 
                              ORDER BY r.tanggal_konsultasi DESC";
                    
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    // Cek jika ada data
                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)) {
                            // Styling badge sederhana berdasarkan kata kunci jurusan
                            $jurusan = $row['hasil_jurusan'];
                            $badgeClass = 'badge-social'; // Default kuning
                            
                            if(strpos($jurusan, 'Teknik') !== false || strpos($jurusan, 'Komputer') !== false) {
                                $badgeClass = 'badge-tech'; // Biru
                            } elseif(strpos($jurusan, 'Dokter') !== false || strpos($jurusan, 'Gizi') !== false) {
                                $badgeClass = 'badge-health'; // Hijau
                            }
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo date('d-m-Y H:i', strtotime($row['tanggal_konsultasi'])); ?></td>
                        <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                        <td><?php echo $row['kualifikasi_rumpun']; ?></td>
                        <td><?php echo $row['klaster_karir']; ?></td>
                        <td>
                            <span class="badge <?php echo $badgeClass; ?>">
                                <?php echo $row['hasil_jurusan']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>Belum ada data konsultasi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>