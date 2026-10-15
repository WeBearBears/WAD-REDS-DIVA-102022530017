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
         { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; padding: 20px; background-color: #f8f9fa; display: flex; justify-content: center; }
        .form-container { width: 100%; max-width: 500px; background: white; padding: 24px; border-radius: 8px; border: 1px solid #ddd; }
        .form-container h2 { margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid #ddd; font-size: 18px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; margin-bottom: 4px; font-size: 13px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }
        .btn-submit { width: 100%; padding: 10px; background-color: #096ACC; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 14px; }
        .btn-kembali { display: block; text-align: center; margin-top: 10px; color: #6c757d; text-decoration: none; font-size: 13px; }
        
        .alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2><?= $is_edit ? 'Form Edit' : 'Form Tambah'; ?> Data Mahasiswa</h2>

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
            
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama); ?>" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($nim); ?>" required placeholder="Contoh: 120123001">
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
                <label for="angkatan">Angkatan</label>
                <select id="angkatan" name="angkatan" required>
                    <option value="" disabled <?= empty($angkatan) ? 'selected' : ''; ?>>-- Pilih Tahun Angkatan --</option>
                    <option value="2026" <?= $angkatan == '2026' ? 'selected' : ''; ?>>2026</option>
                    <option value="2025" <?= $angkatan == '2025' ? 'selected' : ''; ?>>2025</option>
                    <option value="2024" <?= $angkatan == '2024' ? 'selected' : ''; ?>>2024</option>
                    <option value="2023" <?= $angkatan == '2023' ? 'selected' : ''; ?>>2023</option>
                </select>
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

            <div class="form-group">
                <label for="judul_ta">Rencana Judul TA</label>
                <input type="text" id="judul_ta" name="judul_ta" value="<?= htmlspecialchars($judul); ?>" required placeholder="Masukkan judul TA/Skripsi">
            </div>

            <button type="submit" class="btn-submit"><?= $is_edit ? 'Update Data' : 'Simpan Data'; ?></button>
            <a href="dashboard.php" class="btn-kembali">Kembali ke Daftar Tabel</a>
        </form>
    </div>

</body>
</html>