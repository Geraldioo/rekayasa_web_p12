<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    private function aturan($id = null)
    {
        return [
            'nim'      => ['required', 'string', 'max:20', Rule::unique('mahasiswas', 'nim')->ignore($id)],
            'nama'     => 'required|string|max:100',
            'prodi'    => 'required|string|max:100',
            'angkatan' => 'required|integer|min:2000|max:2100',
            'ipk'      => 'required|numeric|min:0|max:4',
        ];
    }

    public function index()
    {
        return response()->json(['data' => Mahasiswa::latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $mhs = Mahasiswa::create($data);

        return response()->json(['message' => 'Data mahasiswa berhasil ditambahkan', 'data' => $mhs], 201);
    }
    public function show(Mahasiswa $mahasiswa)
    {
        return response()->json(['data' => $mahasiswa]);
    }
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate($this->aturan($mahasiswa->id));
        $mahasiswa->update($data);

        return response()->json(['message' => 'Data mahasiswa berhasil diubah', 'data' => $mahasiswa]);
    }
   public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->json(['message' => 'Data mahasiswa berhasil dihapus']);
    }
}
