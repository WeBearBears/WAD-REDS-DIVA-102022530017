<?php
// 1. PANGGUL FILE KONEKSI DATABASE
require_once 'index.php';

// 2. PROSES HAPUS DATA (DELETE) DARI DATABASE
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $query_hapus = "DELETE FROM mahasiswa_ta WHERE id = ?";
    $stmt_hapus  = mysqli_prepare($koneksi, $query_hapus);

    if ($stmt_hapus) {
        mysqli_stmt_bind_param($stmt_hapus, "i", $id);
        
        if (mysqli_stmt_execute($stmt_hapus)) {
            $_SESSION['success'] = "Data mahasiswa berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data: " . mysqli_stmt_error($stmt_hapus);
        }
        
        mysqli_stmt_close($stmt_hapus);
    }

    header("Location: daftar.php");
    exit();
}

// 3. AMBIL DATA DARI DATABASE MYSQL (READ)
$query_tampil = "SELECT * FROM mahasiswa_ta ORDER BY id DESC";
$result       = mysqli_query($koneksi, $query_tampil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - BIDUT Data Mahasiswa TA</title>
    <!-- FontAwesome untuk Ikon Navigasi -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* --- 1. RESET & DASAR --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { display: flex; min-height: 100vh; background-color: #f8f9fa; color: #333; }

        /* --- 2. SIDEBAR NAVIGASI --- */
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom right, #096ACC, #ffffff);
            color: #ecf0f1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: width 0.3s;
            position: fixed;
            height: 100%;
            overflow: hidden;
            z-index: 1002;
        }
        .sidebar.collapsed { width: 70px; }
        .sidebar h2 { text-align: center; padding: 20px 0; font-size: 22px; margin: 0; }
        .sidebar.collapsed h2 { display: none; }
        .sidebar ul { list-style: none; flex: 1; }
        .sidebar ul li a {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: background 0.3s;
        }
        .sidebar ul li a:hover { background: rgba(9, 106, 204, 0.8); }
        .sidebar ul li a i { width: 25px; text-align: center; font-size: 16px; }
        .sidebar.collapsed .link-text { display: none; }
        .sidebar.collapsed ul li a { justify-content: center; }

        /* --- 3. TOPBAR ATAS --- */
        .topbar {
            position: fixed;
            left: 250px;
            right: 0;
            top: 0;
            height: 60px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: left 0.3s;
            z-index: 1001;
        }
        .sidebar.collapsed ~ .topbar { left: 70px; }
        .topbar-left { display: flex; align-items: center; gap: 10px; }
        .toggle-btn { background: transparent; border: none; color: #096ACC; font-size: 20px; cursor: pointer; }
        .topbar h1 { font-size: 18px; color: #333; }


        /* --- 4. KONTEN UTAMA & TABEL --- */
        .main-content {
            margin-left: 250px;
            margin-top: 60px;
            padding: 24px;
            flex: 1;
            transition: margin-left 0.3s;
        }
        .sidebar.collapsed ~ .main-content { margin-left: 70px; }

        .card {
            background: white;
            padding: 24px;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            margin-bottom: 24px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* Tombol Aksi */
        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-tambah { background-color: #096ACC; color: white; }
        .btn-edit { background-color: #ffc107; color: #000; margin-right: 4px; }
        .btn-hapus { background-color: #dc3545; color: white; }

        /* Alert Notifikasi */
        .alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* Tabel Data */
        table { width: 100%; border-collapse: collapse; font-size: 14px; margin-top: 10px; }
        th, td { padding: 12px; border: 1px solid #e5e5e5; text-align: left; }
        th { background-color: #f1f3f5; font-weight: 600; }
        tr:hover { background-color: #f8f9fa; }

        /* --- 5. RESPONSIVE (LAYAR HP) --- */
        @media (max-width: 768px) {
            .sidebar { position: absolute; left: -250px; }
            .sidebar.active { left: 0; }
            .sidebar.collapsed { width: 250px; }
            .sidebar.collapsed .link-text { display: inline; }
            .topbar { left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR NAVIGASI -->
    <div class="sidebar" id="sidebar">
        <h2>BIDUT</h2>
        <ul>
            <li>
                <a href="daftar.php">
                    <i class="fa-solid fa-house"></i>
                    <span class="link-text">Beranda</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fa-solid fa-clipboard-user"></i>
                    <span class="link-text">Presensi</span>
                </a>
            </li>
            <li>
                <a href="daftar.php">
                    <i class="fa-solid fa-file-pen"></i>
                    <span class="link-text">Daftar TA</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="link-text">Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- TOPBAR ATAS -->
    <div class="topbar">
        <div class="topbar-left">
            <button class="toggle-btn" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1>Sistem Kelola Data Mahasiswa TA</h1>
        </div>
        </div>
    </div>

    <!-- AREA KONTEN UTAMA -->
    <div class="main-content" id="main-content">
        
        <div class="card">
            <div class="header-section">
                <h2>Daftar Mahasiswa Peserta TA</h2>
                <!-- Link Menuju Form Tambah Data Baru -->
                <a href="daftar.php" class="btn btn-tambah">+ Tambah Mahasiswa</a>
            </div>

            <!-- TAMPILKAN NOTIFIKASI SUKSES / ERROR -->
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

            <!-- TABEL DARI DATABASE MYSQL -->
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($result && mysqli_num_rows($result) > 0): 
                        while ($row = mysqli_fetch_assoc($result)): 
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nim']); ?></td>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['jurusan']); ?></td>
                            <td><?= htmlspecialchars($row['angkatan']); ?></td>
                            <td><?= ucfirst(htmlspecialchars($row['status'])); ?></td>
                            <td>
                                <!-- Mengirimkan ID database unik ke form tambah/edit -->
                                <a href="upanddel.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                                <!-- Mengirimkan perintah hapus via URL -->
                                <a href="dashboard.php?action=hapus&id=<?= $row['id']; ?>" 
                                   class="btn btn-hapus" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #777;">
                                Belum ada data di database. Klik tombol <b>+ Tambah Mahasiswa</b> di atas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <!-- SCRIPT JAVASCRIPT HANYA UNTUK SIDEBAR TOGGLE -->
    <script>
        function toggleSidebar() {
            let sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
        }
    </script>

</body>
</html>