<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BIDUT Data Mahasiswa TA')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; min-height: 100vh; background-color: #f8f9fa; color: #333; }
        .sidebar { width: 250px; background: linear-gradient(to bottom right, #096ACC, #ffffff); color: #ecf0f1; position: fixed; height: 100%; z-index: 1002; }
        .sidebar h2 { text-align: center; padding: 20px 0; font-size: 22px; }
        .sidebar ul { list-style: none; }
        .sidebar ul li a { display: flex; align-items: center; padding: 15px 20px; color: #ecf0f1; text-decoration: none; }
        .sidebar ul li a i { margin-right: 10px; width: 20px; text-align: center; }
        .topbar { position: fixed; left: 250px; right: 0; top: 0; height: 60px; background: #fff; display: flex; align-items: center; padding: 0 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); z-index: 1001; }
        .main-content { margin-left: 250px; margin-top: 60px; padding: 24px; flex: 1; }
        .alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar">
        <h2>BIDUT</h2>
        <ul>
            <li><a href="{{ route('mahasiswa.index') }}"><i class="fa-solid fa-house"></i><span>Beranda</span></a></li>
            <li><a href="{{ route('mahasiswa.create') }}"><i class="fa-solid fa-file-pen"></i><span>Daftar TA</span></a></li>
        </ul>
    </div>

    <div class="topbar">
        <h1>Sistem Kelola Data Mahasiswa TA</h1>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content') {{-- Tempat inject konten spesifik --}}
    </div>
</body>
</html>