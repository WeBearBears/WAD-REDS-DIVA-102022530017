<?php
session_start();

// 1. HUBUNGKAN KE DATABASE
require_once 'index.php';

// 2. FUNGSI SANITASI INPUT
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// 3. DETEKSI MODE EDIT
$is_edit = false;
$id_edit = null;

// Variabel default untuk mengisi nilai form
$nim = $nama = $fakultas = $jurusan = $angkatan = $sks = $status = $judul = "";

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $is_edit = true;
    $id_edit = intval($_GET['id']);

    // Ambil data lama dari database berdasarkan ID
    $query_get = "SELECT * FROM mahasiswa_ta WHERE id = ?";
    $stmt_get  = mysqli_prepare($koneksi, $query_get);
    
    if ($stmt_get) {
        mysqli_stmt_bind_param($stmt_get, "i", $id_edit);
        mysqli_stmt_execute($stmt_get);
        $result_get = mysqli_stmt_get_result($stmt_get);
        
        if ($row = mysqli_fetch_assoc($result_get)) {
            $nim      = $row['nim'];
            $nama     = $row['nama'];
            $fakultas = $row['fakultas'];
            $jurusan  = $row['jurusan'];
            $angkatan = $row['angkatan'];
            $sks      = $row['sks_lulus'];
            $status   = $row['status'];
            $judul    = $row['judul_ta'];
        }
        mysqli_stmt_close($stmt_get);
    }
}

// 4. PROSES SIMPAN / UPDATE DATA KE DATABASE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Tangkap & Sanitasi input dari Form HTML
    $nim      = sanitize_input($_POST['nim']);
    $nama     = sanitize_input($_POST['nama']);
    $fakultas = sanitize_input($_POST['fakultas']);
    $jurusan  = sanitize_input($_POST['jurusan']);
    $angkatan = sanitize_input($_POST['angkatan']);
    $sks      = sanitize_input($_POST['sks_lulus']);
    $status   = sanitize_input($_POST['status']);
    $judul    = sanitize_input($_POST['judul_ta']);

    // Validasi input jika ada yang kosong
    if (empty($nim) || empty($nama) || empty($fakultas) || empty($jurusan) || 
        empty($angkatan) || empty($sks) || empty($status) || empty($judul)) {
        
        $_SESSION['error'] = "Semua kolom form wajib diisi!";
    } else {
        if ($is_edit) {
            // QUERY UPDATE (Mode Edit)
            $query = "UPDATE mahasiswa_ta SET nim=?, nama=?, fakultas=?, jurusan=?, angkatan=?, sks_lulus=?, status=?, judul_ta=? WHERE id=?";
            $stmt  = mysqli_prepare($koneksi, $query);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssissi", $nim, $nama, $fakultas, $jurusan, $angkatan, $sks, $status, $judul, $id_edit);
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success'] = "Data mahasiswa berhasil diperbarui!";
                } else {
                    $_SESSION['error'] = "Gagal memperbarui data: " . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            // QUERY INSERT (Mode Tambah Baru)
            $query = "INSERT INTO mahasiswa_ta (nim, nama, fakultas, jurusan, angkatan, sks_lulus, status, judul_ta) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt  = mysqli_prepare($koneksi, $query);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssiss", $nim, $nama, $fakultas, $jurusan, $angkatan, $sks, $status, $judul);
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success'] = "Data mahasiswa berhasil disimpan ke database!";
                } else {
                    $_SESSION['error'] = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }

    // Redirect ke daftar.php setelah berhasil simpan/update
    header('Location: daftar.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $is_edit ? 'Edit' : 'Tambah'; ?> Data Mahasiswa</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 40px 20px; 
            background: #f0f2f5; 
            display: flex; 
            justify-content: center; 
            align-items: center;
            min-height: 100vh;
        }
        
        .form-container { 
            width: 100%; 
            max-width: 540px; 
            background: #ffffff; 
            padding: 32px; 
            border-radius: 12px; 
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08); 
        }

        .header-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 12px;
            border-bottom: 2px solid #eef2f6;
        }

        .header-title h2 { 
            font-size: 20px; 
            color: #1e293b;
            font-weight: 700;
        }

        .badge {
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-edit { background-color: #e0f2fe; color: #0369a1; }
        .badge-tambah { background-color: #dcfce7; color: #15803d; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .full-width {
            grid-column: span 2;
        }

        .form-group { margin-bottom: 16px; }
        .form-group label { 
            display: block; 
            margin-bottom: 6px; 
            font-size: 13px; 
            font-weight: 600; 
            color: #475569;
        }
        
        .form-group input, .form-group select { 
            width: 100%; 
            padding: 10px 14px; 
            border: 1px solid #cbd5e1; 
            border-radius: 8px; 
            font-size: 14px; 
            color: #334155;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #2563eb;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .btn-submit { 
            width: 100%; 
            padding: 12px; 
            background-color: <?= $is_edit ? '#0284c7' : '#16a34a'; ?>; 
            color: white; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: 600; 
            font-size: 15px; 
            transition: background 0.2s ease, transform 0.1s ease;
            margin-top: 8px;
        }

        .btn-submit:hover { 
            background-color: <?= $is_edit ? '#0369a1' : '#15803d'; ?>; 
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .btn-kembali { 
            display: inline-block; 
            width: 100%;
            text-align: center; 
            margin-top: 12px; 
            color: #64748b; 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .btn-kembali:hover {
            color: #1e293b;
        }

        .alert { 
            padding: 12px 16px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            font-size: 14px; 
        }
        .alert-success { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        @media (max-width: 480px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

    <div class="form-container">
        <div class="header-title">
            <h2><?= $is_edit ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru'; ?></h2>
            <span class="badge <?= $is_edit ? 'badge-edit' : 'badge-tambah'; ?>">
                <?= $is_edit ? 'Mode Edit' : 'Mode Tambah'; ?>
            </span>
        </div>

        <!-- NOTIFIKASI PESAN SUKSES / ERROR -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- FORM INPUT UTAMA -->
        <form action="" method="POST">
            <div class="form-grid">
                
                <div class="form-group full-width">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama); ?>" required placeholder="Masukkan nama lengkap">
                </div>

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($nim); ?>" required placeholder="Contoh: 120123001">
                </div>

                <div class="form-group">
                    <label for="angkatan">Angkatan</label>
                    <select id="angkatan" name="angkatan" required>
                        <option value="" disabled <?= empty($angkatan) ? 'selected' : ''; ?>>-- Pilih Angkatan --</option>
                        <option value="2026" <?= $angkatan == '2026' ? 'selected' : ''; ?>>2026</option>
                        <option value="2025" <?= $angkatan == '2025' ? 'selected' : ''; ?>>2025</option>
                        <option value="2024" <?= $angkatan == '2024' ? 'selected' : ''; ?>>2024</option>
                        <option value="2023" <?= $angkatan == '2023' ? 'selected' : ''; ?>>2023</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fakultas">Fakultas</label>
                    <input type="text" id="fakultas" name="fakultas" value="<?= htmlspecialchars($fakultas); ?>" required placeholder="Fakultas Rekayasa Industri">
                </div>

                <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" id="jurusan" name="jurusan" value="<?= htmlspecialchars($jurusan); ?>" required placeholder="S1 Sistem Informasi">
                </div>

                <div class="form-group">
                    <label for="sks_lulus">Jumlah SKS Lulus</label>
                    <input type="number" id="sks_lulus" name="sks_lulus" value="<?= htmlspecialchars($sks); ?>" required placeholder="Contoh: 120">
                </div>

                <div class="form-group">
                    <label for="status">Status Keaktifan</label>
                    <select id="status" name="status" required>
                        <option value="" disabled <?= empty($status) ? 'selected' : ''; ?>>Pilih Keaktifan</option>
                        <option value="aktif" <?= $status == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?= $status == 'nonaktif' ? 'selected' : ''; ?>>Non-Aktif</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="judul_ta">Rencana Judul TA</label>
                    <input type="text" id="judul_ta" name="judul_ta" value="<?= htmlspecialchars($judul); ?>" required placeholder="Masukkan judul TA/Skripsi">
                </div>

            </div>

            <button type="submit" class="btn-submit"><?= $is_edit ? 'Update Data' : 'Simpan Data'; ?></button>
            <a href="dashboard.php" class="btn-kembali">← Kembali ke Daftar Tabel</a>
        </form>
    </div>

</body>
</html>
