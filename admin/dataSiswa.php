<?php
session_start();
// Cek Login Admin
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
    <title>Manajemen Siswa - Smart Major</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">

    <style>
    /* CSS Tambahan untuk Modal */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
        /* Black w/ opacity */
        animation: fadeIn 0.3s;
    }

    .modal-content {
        background-color: #fefefe;
        margin: 10% auto;
        padding: 25px;
        border-radius: 15px;
        width: 90%;
        max-width: 500px;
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

    /* Tombol Aksi Tabel */
    .btn-action {
        padding: 6px 10px;
        border-radius: 5px;
        color: white;
        text-decoration: none;
        font-size: 0.85rem;
        margin-right: 5px;
        border: none;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-edit {
        background-color: #f59e0b;
    }

    /* Kuning */
    .btn-edit:hover {
        background-color: #d97706;
    }

    .btn-reset {
        background-color: #3b82f6;
    }

    /* Biru */
    .btn-reset:hover {
        background-color: #2563eb;
    }

    .btn-delete {
        background-color: #ef4444;
    }

    /* Merah */
    .btn-delete:hover {
        background-color: #dc2626;
    }

    .form-group-modal {
        margin-bottom: 15px;
    }

    .form-group-modal label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #555;
    }

    .form-group-modal input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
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
            <li><a href="Dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="data_siswa.php" class="active"><i class="fas fa-users"></i> <span>Data Siswa</span></a></li>
            <li><a href="../backend/logout.php" onclick="return confirm('Yakin ingin keluar?')"><i
                        class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="top-bar">
            <h2>Manajemen Siswa</h2>
            <div class="user-info">Halo, Admin</div>
        </div>

        <!-- Notifikasi -->
        <?php 
        if(isset($_GET['pesan'])){
            $msg = $_GET['pesan'];
            if($msg == 'update_sukses') echo "<div class='alert-box alert-success'>Data user berhasil diupdate.</div>";
            if($msg == 'reset_sukses') echo "<div class='alert-box alert-success'>Password user berhasil direset.</div>";
            if($msg == 'hapus_sukses') echo "<div class='alert-box alert-success'>User berhasil dihapus.</div>";
            if($msg == 'username_ada') echo "<div class='alert-box alert-error'>Username sudah digunakan user lain.</div>";
        }
        ?>

        <div class="table-container">
            <h3 class="section-title">Daftar Akun Siswa</h3>
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Status Tes</th>
                        <th>Hasil Terakhir</th>
                        <th width="20%">Aksi Kontrol</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Query mengambil SEMUA user tipe siswa (LEFT JOIN agar yang belum tes tetap muncul)
                    // Subquery digunakan untuk mengambil hasil tes TERBARU saja per user
                    $query = "SELECT u.*, 
                              (SELECT hasil_jurusan FROM riwayat_konsultasi WHERE id_user = u.id_user ORDER BY tanggal_konsultasi DESC LIMIT 1) as hasil_terakhir
                              FROM users u 
                              WHERE u.role = 'user' 
                              ORDER BY u.nama_lengkap ASC";
                    
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)) {
                            $has_result = !empty($row['hasil_terakhir']);
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                        <td>
                            <?php if($has_result): ?>
                            <span class="badge badge-health"><i class="fas fa-check"></i> Sudah</span>
                            <?php else: ?>
                            <span class="badge" style="background:#eee; color:#666"><i class="fas fa-clock"></i>
                                Belum</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $has_result ? $row['hasil_terakhir'] : '-'; ?></td>
                        <td>
                            <!-- Tombol Edit -->
                            <button class="btn-action btn-edit"
                                onclick="openEdit('<?php echo $row['id_user']; ?>', '<?php echo $row['nama_lengkap']; ?>', '<?php echo $row['username']; ?>')"
                                title="Edit User">
                                <i class="fas fa-edit"></i>
                            </button>
                            <!-- Tombol Reset Password -->
                            <button class="btn-action btn-reset"
                                onclick="openReset('<?php echo $row['id_user']; ?>', '<?php echo $row['nama_lengkap']; ?>')"
                                title="Reset Password">
                                <i class="fas fa-key"></i>
                            </button>
                            <!-- Tombol Hapus -->
                            <button class="btn-action btn-delete"
                                onclick="openDelete('<?php echo $row['id_user']; ?>', '<?php echo $row['nama_lengkap']; ?>')"
                                title="Hapus User">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' align='center'>Belum ada data siswa.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= MODAL EDIT ================= -->
    <div id="modalEdit" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('modalEdit')">&times;</span>
            <div class="modal-header">
                <h3>Edit Data Siswa</h3>
            </div>
            <form action="../backend/siswaHandler.php" method="POST">
                <input type="hidden" name="id_user" id="edit_id">
                <div class="form-group-modal">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="edit_nama" required>
                </div>
                <div class="form-group-modal">
                    <label>Username / NISN</label>
                    <input type="text" name="username" id="edit_username" required>
                </div>
                <button type="submit" name="edit_user" class="btn-login" style="padding: 10px;">Simpan
                    Perubahan</button>
            </form>
        </div>
    </div>

    <!-- ================= MODAL RESET PASSWORD ================= -->
    <div id="modalReset" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('modalReset')">&times;</span>
            <div class="modal-header">
                <h3>Reset Password Siswa</h3>
            </div>
            <p style="margin-bottom: 15px;">Setel ulang password untuk siswa: <b id="reset_nama_display"></b></p>
            <form action="../backend/siswaHandler.php" method="POST">
                <input type="hidden" name="id_user" id="reset_id">
                <div class="form-group-modal">
                    <label>Password Baru</label>
                    <input type="text" name="password_baru" placeholder="Masukkan password baru..." required>
                </div>
                <button type="submit" name="reset_password" class="btn-login"
                    style="padding: 10px; background-color: var(--secondary-color);">Reset Password</button>
            </form>
        </div>
    </div>

    <!-- ================= MODAL HAPUS ================= -->
    <div id="modalDelete" class="modal">
        <div class="modal-content" style="text-align: center;">
            <span class="close" onclick="closeModal('modalDelete')">&times;</span>
            <div style="color: #ef4444; font-size: 3rem; margin-bottom: 10px;"><i class="fas fa-exclamation-circle"></i>
            </div>
            <h3>Hapus Siswa?</h3>
            <p style="margin-bottom: 20px;">Anda akan menghapus siswa: <b id="delete_nama_display"></b>.<br>Seluruh data
                riwayat tes siswa ini juga akan terhapus.</p>

            <form action="../backend/siswaHandler.php" method="POST">
                <input type="hidden" name="id_user" id="delete_id">
                <button type="submit" name="hapus_user" class="btn-login"
                    style="padding: 10px; background-color: #ef4444;">Ya, Hapus Permanen</button>
                <button type="button" onclick="closeModal('modalDelete')" class="btn-login"
                    style="padding: 10px; background-color: #ddd; color: #333; margin-top: 10px;">Batal</button>
            </form>
        </div>
    </div>

    <script>
    // Fungsi Buka Modal Edit
    function openEdit(id, nama, username) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_username').value = username;
        document.getElementById('modalEdit').style.display = "block";
    }

    // Fungsi Buka Modal Reset
    function openReset(id, nama) {
        document.getElementById('reset_id').value = id;
        document.getElementById('reset_nama_display').innerText = nama;
        document.getElementById('modalReset').style.display = "block";
    }

    // Fungsi Buka Modal Hapus
    function openDelete(id, nama) {
        document.getElementById('delete_id').value = id;
        document.getElementById('delete_nama_display').innerText = nama;
        document.getElementById('modalDelete').style.display = "block";
    }

    // Fungsi Tutup Modal
    function closeModal(modalName) {
        document.getElementById(modalName).style.display = "none";
    }

    // Tutup modal jika klik di luar area konten
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = "none";
        }
    }
    </script>
</body>

</html>