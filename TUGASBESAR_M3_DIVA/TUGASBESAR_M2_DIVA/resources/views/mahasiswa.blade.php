@extends('layouts.app') {{-- Menggunakan layout utama --}}

@section('title', 'Beranda - BIDUT Data Mahasiswa TA') {{-- Menentukan judul halaman --}}

@push('styles')
<style>
    .card { background: white; padding: 24px; border-radius: 8px; border: 1px solid #e5e5e5; }
    .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .btn { padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; border: none; }
    .btn-tambah { background-color: #096ACC; color: white; }
    .btn-edit { background-color: #ffc107; color: #000; margin-right: 4px; }
    .btn-hapus { background-color: #dc3545; color: white; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; margin-top: 10px; }
    th, td { padding: 12px; border: 1px solid #e5e5e5; text-align: left; }
    th { background-color: #f1f3f5; font-weight: 600; }
    tr:hover { background-color: #f8f9fa; }
</style>
@endpush

@section('content')
<div class="card">
    <div class="header-section">
        <h2>Daftar Mahasiswa Peserta TA</h2>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-tambah">+ Tambah Mahasiswa</a> {{-- Menggunakan route bawaan --}}
    </div>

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
            @forelse($mahasiswa as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row->nim }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->jurusan }}</td>
                    <td>{{ $row->angkatan }}</td>
                    <td>{{ ucfirst($row->status) }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.edit', $row->id) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('mahasiswa.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #777;">
                        Belum ada data di database. Klik tombol <b>+ Tambah Mahasiswa</b> di atas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection