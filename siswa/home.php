<?php
session_start();
// Cek Login User
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "user") {
    header("location:../login.php?pesan=belum_login");
    exit();
}

include '../config/koneksi.php';

// Inisialisasi variabel hasil
$hasil_diagnosa = null;

// ============================================================
// LOGIKA SISTEM PAKAR (FORWARD CHAINING)
// ============================================================
if (isset($_POST['submit_diagnosa'])) {
    
    $id_user = $_SESSION['id_user'];
    
    // 1. AMBIL FAKTA (INPUT USER)
    $nilai_mtk = $_POST['nilai_mtk'];
    $nilai_ipa = $_POST['nilai_ipa']; // Rata-rata Fisika/Kimia/Bio
    $nilai_ips = $_POST['nilai_ips']; // Rata-rata Eko/Geo/Sos
    
    // Perbaikan: Pisahkan Bahasa Indonesia dan Inggris
    $nilai_bind = $_POST['nilai_bind'];
    $nilai_bing = $_POST['nilai_bing'];
    
    // Hitung rata-rata bahasa untuk keperluan rumus
    $nilai_bhs_rata = ($nilai_bind + $nilai_bing) / 2;

    $minat_pilihan = $_POST['minat'];
    $kepribadian   = $_POST['kepribadian'];

    // 2. RULE BASE PROCESSING
    
    // --- RULE 1: PENENTUAN KUALIFIKASI RUMPUN ---
    // Logika: Bandingkan rata-rata nilai Eksakta vs Sosial+Bahasa
    $avg_saintek = ($nilai_mtk + $nilai_ipa) / 2;
    $avg_soshum  = ($nilai_ips + $nilai_bhs_rata) / 2;

    if ($avg_saintek >= $avg_soshum) {
        $rumpun = "Saintek";
    } else {
        $rumpun = "Soshum";
    }

    // --- RULE 2 & 3: PENENTUAN KLASTER & JURUSAN AKHIR ---
    $jurusan_akhir = "Umum"; 
    $klaster = "Umum";

    if ($rumpun == "Saintek") {
        if ($minat_pilihan == "Teknik_Komputer") {
            $klaster = "Teknologi & Rekayasa";
            if ($kepribadian == "Analitis" || $kepribadian == "Teliti") {
                $jurusan_akhir = "Teknik Informatika";
            } elseif ($kepribadian == "Kreatif") {
                $jurusan_akhir = "Arsitektur";
            } else {
                $jurusan_akhir = "Teknik Sipil";
            }
        } 
        elseif ($minat_pilihan == "Kesehatan") {
            $klaster = "Kesehatan";
            if ($kepribadian == "Empati" || $kepribadian == "Teliti") {
                $jurusan_akhir = "Pendidikan Dokter";
            } else {
                $jurusan_akhir = "Farmasi";
            }
        }
        else {
            $klaster = "Campuran";
            $jurusan_akhir = "Sistem Informasi"; 
        }

    } else {
        // Cabang Soshum
        if ($minat_pilihan == "Bisnis_Ekonomi") {
            $klaster = "Ekonomi & Bisnis";
            if ($kepribadian == "Teliti" || $kepribadian == "Analitis") {
                $jurusan_akhir = "Akuntansi";
            } elseif ($kepribadian == "Pemimpin" || $kepribadian == "Komunikatif") {
                $jurusan_akhir = "Manajemen Bisnis";
            } else {
                $jurusan_akhir = "Ekonomi Pembangunan";
            }
        }
        elseif ($minat_pilihan == "Sosial_Hukum") {
            $klaster = "Sosial Humaniora";
            if ($kepribadian == "Analitis" || $kepribadian == "Komunikatif") {
                $jurusan_akhir = "Ilmu Hukum";
            } else {
                $jurusan_akhir = "Psikologi";
            }
        }
        elseif ($minat_pilihan == "Seni_Desain") {
            $klaster = "Seni & Kreatif";
            $jurusan_akhir = "Desain Komunikasi Visual";
        }
        else {
            $klaster = "Sosial";
            $jurusan_akhir = "Ilmu Komunikasi";
        }
    }

    // 3. SIMPAN HASIL KE DATABASE
    $query_simpan = "INSERT INTO riwayat_konsultasi (id_user, tanggal_konsultasi, kualifikasi_rumpun, klaster_karir, hasil_jurusan) 
                     VALUES ('$id_user', NOW(), '$rumpun', '$klaster', '$jurusan_akhir')";
    
    if (mysqli_query($koneksi, $query_simpan)) {
        $hasil_diagnosa = [
            'rumpun' => $rumpun,
            'klaster' => $klaster,
            'jurusan' => $jurusan_akhir
        ];
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Minat Bakat - Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
    .form-section {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }

    .section-header {
        border-bottom: 2px solid #f0f2f5;
        padding-bottom: 15px;
        margin-bottom: 25px;
        color: var(--primary-color);
        font-weight: 700;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* CSS Grid Baru yang Lebih Spesifik */
    .form-grid-3 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    /* Media Query untuk Desktop: Pastikan 3 kolom dan 2 kolom */
    @media (min-width: 768px) {
        .form-grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .form-grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        color: #444;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-group input,
    .form-group select {
        padding: 12px 15px;
        border: 2px solid #e1e4e8;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #fafafa;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: var(--primary-color);
        background-color: #fff;
        box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
        outline: none;
    }

    .input-category-label {
        font-size: 0.9rem;
        color: #888;
        font-weight: 600;
        margin-bottom: 15px;
        margin-top: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Result Box Styling */
    .result-box {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 40px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 40px;
        box-shadow: 0 10px 25px rgba(74, 144, 226, 0.2);
        animation: slideDown 0.6s ease;
    }

    .result-major {
        font-size: 2.8rem;
        font-weight: 800;
        margin: 15px 0;
        text-transform: uppercase;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
</head>

<body class="admin-page">

    <!-- Navbar -->
    <div
        style="background: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 99;">
        <div
            style="font-weight: 700; font-size: 1.3rem; color: var(--primary-color); display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-graduation-cap"></i> SmartMajor
        </div>
        <div>
            <span style="margin-right: 20px; color: #666; font-size: 0.9rem;">Halo,
                <b><?php echo $_SESSION['nama_lengkap']; ?></b></span>
            <a href="../backend/logout.php" onclick="return confirm('Yakin ingin keluar?')"
                style="color: #dc2626; text-decoration: none; font-weight: 600; font-size: 0.9rem;">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </div>
    </div>

    <div class="main-content"
        style="margin-left: 0; width: 100%; max-width: 900px; margin: 40px auto; padding: 0 20px;">

        <!-- HASIL DIAGNOSA -->
        <?php if ($hasil_diagnosa): ?>
        <div class="result-box">
            <div style="font-size: 1.1rem; opacity: 0.9;">Berdasarkan analisis potensi akademik & kepribadian, kamu
                cocok di:</div>
            <div class="result-major"><?php echo $hasil_diagnosa['jurusan']; ?></div>
            <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
                <span
                    style="background: rgba(255,255,255,0.2); padding: 8px 20px; border-radius: 30px; font-size: 0.9rem;">
                    <i class="fas fa-layer-group"></i> Rumpun: <?php echo $hasil_diagnosa['rumpun']; ?>
                </span>
                <span
                    style="background: rgba(255,255,255,0.2); padding: 8px 20px; border-radius: 30px; font-size: 0.9rem;">
                    <i class="fas fa-sitemap"></i> Kluster: <?php echo $hasil_diagnosa['klaster']; ?>
                </span>
            </div>
            <div style="margin-top: 25px;">
                <a href="home.php"
                    style="color: white; font-weight: 600; text-decoration: none; border-bottom: 2px solid rgba(255,255,255,0.5); padding-bottom: 2px;">
                    <i class="fas fa-redo"></i> Coba Tes Ulang
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- FORMULIR -->
        <form method="POST" action="">

            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="font-size: 1.8rem; color: var(--text-color);">Formulir Asesmen</h2>
                <p style="color: #888;">Isi data dengan jujur untuk hasil yang akurat</p>
            </div>

            <!-- BAGIAN 1: NILAI AKADEMIK -->
            <div class="form-section">
                <h3 class="section-header"><i class="fas fa-book-open"></i> Nilai Rapor (Skala 0-100)</h3>

                <!-- Kelompok 1: Mata Pelajaran Inti (3 Kolom) -->
                <div class="input-category-label">Mata Pelajaran Inti</div>
                <div class="form-grid-3" style="margin-bottom: 25px;">
                    <div class="form-group">
                        <label>Matematika</label>
                        <input type="number" name="nilai_mtk" min="0" max="100" required placeholder="Contoh: 85">
                    </div>
                    <div class="form-group">
                        <label>IPA (Fis/Kim/Bio)</label>
                        <input type="number" name="nilai_ipa" min="0" max="100" required placeholder="Contoh: 80">
                    </div>
                    <div class="form-group">
                        <label>IPS (Eko/Geo/Sos)</label>
                        <input type="number" name="nilai_ips" min="0" max="100" required placeholder="Contoh: 75">
                    </div>
                </div>

                <!-- Kelompok 2: Bahasa (2 Kolom) -->
                <div class="input-category-label">Kelompok Bahasa</div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Bahasa Indonesia</label>
                        <input type="number" name="nilai_bind" min="0" max="100" required placeholder="Contoh: 90">
                    </div>
                    <div class="form-group">
                        <label>Bahasa Inggris</label>
                        <input type="number" name="nilai_bing" min="0" max="100" required placeholder="Contoh: 88">
                    </div>
                </div>
            </div>

            <!-- BAGIAN 2: MINAT & KEPRIBADIAN -->
            <div class="form-section">
                <h3 class="section-header"><i class="fas fa-user-astronaut"></i> Minat & Kepribadian</h3>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Minat Utama</label>
                        <select name="minat" required>
                            <option value="" disabled selected>-- Pilih Bidang Diminati --</option>
                            <option value="Teknik_Komputer">Teknologi, Komputer & Rekayasa</option>
                            <option value="Kesehatan">Kesehatan & Kedokteran</option>
                            <option value="Bisnis_Ekonomi">Bisnis, Ekonomi & Manajemen</option>
                            <option value="Sosial_Hukum">Hukum, Sosial & Hubungan Masyarakat</option>
                            <option value="Seni_Desain">Seni, Desain & Kreativitas</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Karakter Dominan</label>
                        <select name="kepribadian" required>
                            <option value="" disabled selected>-- Pilih Sifat Kamu --</option>
                            <option value="Analitis">Analitis (Logis & Suka Data)</option>
                            <option value="Kreatif">Kreatif (Imajinatif & Inovatif)</option>
                            <option value="Teliti">Teliti (Detail & Terstruktur)</option>
                            <option value="Empati">Empati (Peduli & Suka Menolong)</option>
                            <option value="Komunikatif">Komunikatif (Pandai Bicara)</option>
                            <option value="Pemimpin">Pemimpin (Tegas & Berani)</option>
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" name="submit_diagnosa" class="btn-login"
                style="font-size: 1.1rem; padding: 18px; border-radius: 12px; margin-top: 10px;">
                <i class="fas fa-search-plus"></i> ANALISA JURUSAN SAYA
            </button>

        </form>
    </div>

</body>

</html>