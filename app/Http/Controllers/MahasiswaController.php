<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

// Asumsi kolom: nim, nama, email, jurusan (sesuaikan dengan project kamu)
class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.index');
    }

    // Dipanggil AJAX untuk menampilkan + mencari data
    public function data(Request $request)
    {
        $cari = $request->query('cari');

        // AMAN dari SQL Injection: Eloquent memakai parameter binding otomatis
        $query = Mahasiswa::query();
        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', '%' . $cari . '%')
                  ->orWhere('nim', 'like', '%' . $cari . '%');
            });
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        // XSS: buang tag HTML dari input sebelum disimpan
        $data['nama']    = strip_tags($data['nama']);
        $data['jurusan'] = strip_tags($data['jurusan']);

        $mahasiswa = Mahasiswa::create($data);

        return response()->json(['message' => 'Data berhasil ditambahkan', 'data' => $mahasiswa], 201);
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $data = $this->validasi($request, $id);

        $data['nama']    = strip_tags($data['nama']);
        $data['jurusan'] = strip_tags($data['jurusan']);

        $mahasiswa->update($data);

        return response()->json(['message' => 'Data berhasil diubah', 'data' => $mahasiswa]);
    }

    public function destroy($id)
    {
        Mahasiswa::findOrFail($id)->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }

    // Validasi input (dipakai store & update)
    private function validasi(Request $request, $id = null)
    {
        return $request->validate([
            'nim'     => 'required|digits_between:8,15|unique:mahasiswas,nim,' . $id,
            'nama'    => ['required', 'max:100', "regex:/^[\pL\s\.\']+$/u"],
            'email'   => 'required|email|unique:mahasiswas,email,' . $id,
            'jurusan' => 'required|max:50',
        ], [
            'nim.required'        => 'NIM wajib diisi.',
            'nim.digits_between'  => 'NIM harus berupa angka 8-15 digit.',
            'nim.unique'          => 'NIM sudah terdaftar.',
            'nama.required'       => 'Nama wajib diisi.',
            'nama.regex'          => 'Nama hanya boleh huruf, spasi, titik, dan apostrof.',
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah terdaftar.',
            'jurusan.required'    => 'Jurusan wajib diisi.',
        ]);
    }
}
