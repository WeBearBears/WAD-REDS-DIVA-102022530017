@extends('layouts.app')

@section('title', ($is_edit ? 'Edit' : 'Tambah') . ' Data Mahasiswa')

@push('styles')
<style>
    .form-container { width: 100%; max-width: 540px; background: #ffffff; padding: 32px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08); margin: 0 auto; }
    .header-title { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; padding-bottom: 12px; border-bottom: 2px solid #eef2f6; }
    .header-title h2 { font-size: 20px; color: #1e293b; font-weight: 700; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .full-width { grid-column: span 2; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #475569; }
    .form-group input, .form-group select { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background-color: #f8fafc; }
    .btn-submit { width: 100%; padding: 12px; background-color: {{ $is_edit ? '#0284c7' : '#16a34a' }}; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 15px; margin-top: 8px; }
    .btn-kembali { display: inline-block; width: 100%; text-align: center; margin-top: 12px; color: #64748b; text-decoration: none; font-size: 14px; }
</style>
@endpush

@section('content')
<div class="form-container">
    <div class="header-title">
        <h2>{{ $is_edit ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru' }}</h2>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $is_edit ? route('mahasiswa.update', $mahasiswa->id) : route('mahasiswa.store') }}" method="POST">
        @csrf
        @if($is_edit)
            @method('PUT')
        @endif

        <div class="form-grid">
            <!-- Poin 5: Input Nama khusus huruf dan spasi -->
            <div class="form-group full-width">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" 
                       onkeypress="return /^[a-zA-Z\s]$/.test(event.key)"
                       required placeholder="Masukkan nama lengkap (huruf saja)">
            </div>

            <!-- Poin 4: Input NIM khusus angka saja -->
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" 
                       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                       required placeholder="Contoh: 120123001">
            </div>

            <div class="form-group">
                <label for="angkatan">Angkatan</label>
                <select id="angkatan" name="angkatan" required>
                    <option value="" disabled {{ old('angkatan', $mahasiswa->angkatan) ? '' : 'selected' }}>-- Pilih Angkatan --</option>
                    @foreach(['2026', '2025', '2024', '2023'] as $tahun)
                        <option value="{{ $tahun }}" {{ old('angkatan', $mahasiswa->angkatan) == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="fakultas">Fakultas</label>
                <input type="text" id="fakultas" name="fakultas" value="{{ old('fakultas', $mahasiswa->fakultas) }}" required placeholder="Fakultas Rekayasa Industri">
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}" required placeholder="S1 Sistem Informasi">
            </div>

            <!-- Poin 1: Minimum (0) dan Maksimum (160) SKS -->
            <div class="form-group">
                <label for="sks_lulus">Jumlah SKS Lulus (0-160)</label>
                <input type="number" id="sks_lulus" name="sks_lulus" min="0" max="160" value="{{ old('sks_lulus', $mahasiswa->sks_lulus) }}" required placeholder="Contoh: 120">
            </div>

            <div class="form-group">
                <label for="status">Status Keaktifan</label>
                <select id="status" name="status" required>
                    <option value="" disabled {{ old('status', $mahasiswa->status) ? '' : 'selected' }}>Pilih Keaktifan</option>
                    <option value="aktif" {{ old('status', $mahasiswa->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $mahasiswa->status) == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label for="judul_ta">Rencana Judul TA</label>
                <input type="text" id="judul_ta" name="judul_ta" value="{{ old('judul_ta', $mahasiswa->judul_ta) }}" required placeholder="Masukkan judul TA/Skripsi">
            </div>
        </div>

        <button type="submit" class="btn-submit">{{ $is_edit ? 'Update Data' : 'Simpan Data' }}</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn-kembali">← Kembali ke Daftar Tabel</a>
    </form>
</div>
@endsection