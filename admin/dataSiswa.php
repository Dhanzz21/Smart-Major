<?php
session_start();
// 1. Cek Login & Role Admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("location:../login.php?pesan=belum_login");
    exit();
}

// 2. Hubungkan ke database
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Smart Major</title>

    <!-- Font Google & Icon -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- CSS Utama (Mundur satu folder) -->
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
            <!-- Link Dashboard -->
            <li>
                <a href="Dashboard.php">
                    <i class="fas fa-home"></i> <span>Dashboard</span>
                </a>
            </li>
            <!-- Link Data Siswa (Sedang Aktif) -->
            <li>
                <a href="data_siswa.php" class="active">
                    <i class="fas fa-users"></i> <span>Data Siswa</span>
                </a>
            </li>
            <!-- Link Logout -->
            <li>
                <a href="../backend/logout.php" onclick="return confirm('Yakin ingin keluar?')">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">

        <!-- Header -->
        <div class="top-bar">
            <h2>Data Siswa</h2>
            <div class="user-info">
                <i class="fas fa-user-tie"></i> Admin Panel
            </div>
        </div>

        <!-- Tabel Data Siswa -->
        <div class="table-container">
            <h3 class="section-title">Rekapitulasi Hasil Tes Siswa</h3>

            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>NISN / Username</th>
                        <th>Nama Lengkap</th>
                        <th>Tanggal Tes</th>
                        <th>Rumpun</th>
                        <th>Rekomendasi Jurusan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Query: Mengambil data siswa yang SUDAH ada di tabel riwayat_konsultasi
                    // Menggunakan INNER JOIN agar hanya siswa yang sudah tes yang muncul
                    $query = "SELECT u.username, u.nama_lengkap, r.* FROM riwayat_konsultasi r 
                              INNER JOIN users u ON r.id_user = u.id_user 
                              ORDER BY r.tanggal_konsultasi DESC";
                    
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)) {
                            // Logika Badge Warna
                            $jurusan = $row['hasil_jurusan'];
                            $badgeClass = 'badge-social'; 
                            
                            if(strpos($jurusan, 'Teknik') !== false || strpos($jurusan, 'Komputer') !== false || strpos($jurusan, 'Sistem') !== false) {
                                $badgeClass = 'badge-tech'; 
                            } elseif(strpos($jurusan, 'Dokter') !== false || strpos($jurusan, 'Gizi') !== false || strpos($jurusan, 'Perawat') !== false) {
                                $badgeClass = 'badge-health';
                            }
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                        <td><?php echo date('d M Y, H:i', strtotime($row['tanggal_konsultasi'])); ?> WIB</td>
                        <td><?php echo $row['kualifikasi_rumpun']; ?></td>
                        <td>
                            <span class="badge <?php echo $badgeClass; ?>">
                                <?php echo $row['hasil_jurusan']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; padding: 20px;'>Belum ada siswa yang mengisi sistem pakar.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>