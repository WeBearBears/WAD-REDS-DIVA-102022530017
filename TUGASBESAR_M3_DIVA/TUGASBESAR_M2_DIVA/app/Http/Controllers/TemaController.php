<?php

namespace App\Http\Controllers;

use App\Models\MahasiswaTa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TemaController extends Controller
{
    public function index()
    {
        $mahasiswa = MahasiswaTa::orderBy('id', 'desc')->get();
        return view('mahasiswa', compact('mahasiswa'));
    }

    public function create()
    {
        return view('form', [
            'is_edit'   => false,
            'mahasiswa' => new MahasiswaTa()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => [
                'required',
                'regex:/^[a-zA-Z\s]+$/', // Hanya Alfabet dan Spasi
            ],
            'nim' => [
                'required',
                'numeric', // Hanya Angka
                Rule::unique('mahasiswa_ta')->where(function ($query) use ($request) {
                    return $query->where('nim', $request->nim)
                                 ->where('nama', $request->nama);
                }),
            ],
            'fakultas'  => 'required|string',
            'jurusan'   => 'required|string',
            'angkatan'  => 'required',
            'sks_lulus' => 'required|numeric|min:100|max:120', // Min 100 & Max 120
            'status'    => 'required|in:aktif,nonaktif',
            'judul_ta'  => 'required|string',
        ], [
            'nama.regex'    => 'Nama Lengkap hanya boleh diisi alfabet (huruf) dan spasi!',
            'nim.numeric'   => 'NIM hanya boleh diisi nomor angka saja!',
            'nim.unique'    => 'Kombinasi NIM dan Nama tersebut sudah terdaftar dalam sistem!',
            'sks_lulus.min' => 'Jumlah SKS Lulus minimal adalah 100 SKS!',
            'sks_lulus.max' => 'Jumlah SKS Lulus maksimal adalah 120 SKS!',
            'required'      => 'Semua kolom form wajib diisi!',
        ]);

        MahasiswaTa::create($request->all());

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil disimpan ke database!');
    }

    public function edit($id)
    {
        $mahasiswa = MahasiswaTa::findOrFail($id);
        return view('form', [
            'is_edit'   => true,
            'mahasiswa' => $mahasiswa
        ]);
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = MahasiswaTa::findOrFail($id);

        $request->validate([
            'nama' => [
                'required',
                'regex:/^[a-zA-Z\s]+$/',
            ],
            'nim' => [
                'required',
                'numeric',
                Rule::unique('mahasiswa_ta')->where(function ($query) use ($request) {
                    return $query->where('nim', $request->nim)
                                 ->where('nama', $request->nama);
                })->ignore($id),
            ],
            'fakultas'  => 'required|string',
            'jurusan'   => 'required|string',
            'angkatan'  => 'required',
            'sks_lulus' => 'required|numeric|min:100|max:120',
            'status'    => 'required|in:aktif,nonaktif',
            'judul_ta'  => 'required|string',
        ], [
            'nama.regex'    => 'Nama Lengkap hanya boleh diisi alfabet (huruf) dan spasi!',
            'nim.numeric'   => 'NIM hanya boleh diisi nomor angka saja!',
            'nim.unique'    => 'Kombinasi NIM dan Nama tersebut sudah terdaftar pada data lain!',
            'sks_lulus.min' => 'Jumlah SKS Lulus minimal adalah 100 SKS!',
            'sks_lulus.max' => 'Jumlah SKS Lulus maksimal adalah 120 SKS!',
            'required'      => 'Semua kolom form wajib diisi!',
        ]);

        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mahasiswa = MahasiswaTa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}
