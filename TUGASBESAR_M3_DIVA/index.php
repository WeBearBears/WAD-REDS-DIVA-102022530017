<?php
// 1. AKTIFKAN SESI APLIKASI
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. CONFIGURASI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$db   = "data_mahasiswa";

// 3. MEMBUAT KONEKSI
$koneksi = mysqli_connect($host, $user, $pass, $db);

// 4. CEK KONEKSI
if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>