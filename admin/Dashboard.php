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
    <title>Dashboard Admin - Smart Major</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
    /* CSS Modal (Disamakan dengan Data Siswa) */
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadeIn 0.3s;
    }

    .modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 25px;
        border-radius: 15px;
        width: 90%;
        max-width: 900px;
        /* Lebar extra untuk tabel */
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        position: relative;
        animation: slideUp 0.3s;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slideUp {
        from {
            transform: translateY(-20px);
        }

        to {
            transform: translateY(0);
        }
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close:hover {
        color: #000;
    }

    .modal-header h3 {
        margin-bottom: 20px;
        color: var(--primary-color);
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 10px;
    }
    </style>
</head>

<body class="admin-page">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-graduation-cap"></i> <span>SmartMajor</span>
        </div>
        <ul class="nav-links">
            <li><a href="Dashboard.php" class="active"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="dataSiswa.php"><i class="fas fa-users"></i> <span>Data Siswa</span></a></li>
            <li><a href="../backend/logout.php" onclick="return confirm('Yakin Keluar?')"><i
                        class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="top-bar">
            <h2>Dashboard Overview</h2>
            <div class="user-info">Halo, <?php echo $_SESSION['nama_lengkap']; ?> (Admin)</div>
        </div>

        <!-- STATS CARDS -->
        <div class="stats-grid">
            <?php
            // Hitung statistik singkat
            $q_siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT count(*) as t FROM users WHERE role='user'"));
            $q_tes = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT count(*) as t FROM riwayat_konsultasi"));
            ?>
            <div class="card">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <div class="card-info">
                    <h3><?php echo $q_siswa['t']; ?></h3>
                    <p>Total Siswa</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-file-alt"></i></div>
                <div class="card-info">
                    <h3><?php echo $q_tes['t']; ?></h3>
                    <p>Total Konsultasi</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-calendar"></i></div>
                <div class="card-info">
                    <h3><?php echo date('d M'); ?></h3>
                    <p>Hari Ini</p>
                </div>
            </div>
        </div>

        <div class="table-container">
            <h3 class="section-title">5 Konsultasi Terakhir</h3>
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
                    // Query LIMIT 5 untuk tampilan Dashboard Utama
                    $query = mysqli_query($koneksi, "SELECT u.nama_lengkap, r.* FROM riwayat_konsultasi r JOIN users u ON r.id_user = u.id_user ORDER BY r.tanggal_konsultasi DESC LIMIT 10");
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)){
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

            <!-- TOMBOL LIHAT SELENGKAPNYA (TRIGGER MODAL) -->
            <div style="margin-top: 15px; text-align: right;">
                <a href="#" onclick="openModal()" style="text-decoration: none; color: #4a90e2; font-weight: 600;">Lihat
                    Seluruh Riwayat &rarr;</a>
            </div>
        </div>
    </div>

    <!-- MODAL HISTORY FULL (Hidden by Default) -->
    <div id="modalHistory" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div class="modal-header">
                <h3>Seluruh Riwayat Konsultasi</h3>
            </div>

            <!-- Area Scrollable untuk Tabel Panjang -->
            <div style="overflow-y: auto; max-height: 400px;">
                <table style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal & Waktu</th>
                            <th>Nama Siswa</th>
                            <th>Rumpun</th>
                            <th>Klaster</th>
                            <th>Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Query FULL tanpa LIMIT
                        $query_full = mysqli_query($koneksi, "SELECT u.nama_lengkap, r.* FROM riwayat_konsultasi r JOIN users u ON r.id_user = u.id_user ORDER BY r.tanggal_konsultasi DESC");
                        $nomor = 1;
                        if(mysqli_num_rows($query_full) > 0){
                            while($r = mysqli_fetch_assoc($query_full)){
                        ?>
                        <tr>
                            <td><?php echo $nomor++; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($r['tanggal_konsultasi'])); ?></td>
                            <td><?php echo $r['nama_lengkap']; ?></td>
                            <td><?php echo $r['kualifikasi_rumpun']; ?></td>
                            <td><?php echo $r['klaster_karir']; ?></td>
                            <td><b><?php echo $r['hasil_jurusan']; ?></b></td>
                        </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='6' align='center'>Belum ada data.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Script Kontrol Modal -->
    <script>
    var modal = document.getElementById("modalHistory");

    function openModal() {
        modal.style.display = "block";
    }

    function closeModal() {
        modal.style.display = "none";
    }

    // Tutup jika klik diluar area modal content
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
    </script>
</body>

</html>