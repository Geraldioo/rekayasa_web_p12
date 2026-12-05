<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Halaman demo untuk tangkapan layar laporan
class KeamananController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');
        $hasil = collect();
        $sqlEloquent = $sqlBuilder = $sqlBinding = null;
        $bindings = [];

        if ($cari) {
            // 1. Eloquent ORM
            $eloquent = Mahasiswa::where('nama', 'like', '%' . $cari . '%');
            $sqlEloquent = $eloquent->toSql();
            $bindings = $eloquent->getBindings();
            $hasil = $eloquent->get();

            // 2. Query Builder
            $builder = DB::table('mahasiswas')->where('nama', 'like', '%' . $cari . '%');
            $sqlBuilder = $builder->toSql();

            // 3. Parameter binding manual (tanda tanya = placeholder)
            $sqlBinding = 'SELECT * FROM mahasiswas WHERE nama LIKE ?';
            DB::select($sqlBinding, ['%' . $cari . '%']);
        }

        return view('keamanan.demo', compact('cari', 'hasil', 'sqlEloquent', 'sqlBuilder', 'sqlBinding', 'bindings'));
    }

    public function kirimKomentar(Request $request)
    {
        $request->validate([
            'komentar' => 'required|max:200',
        ], [
            'komentar.required' => 'Komentar wajib diisi.',
            'komentar.max'      => 'Komentar maksimal 200 karakter.',
        ]);

        return back()->with([
            'asli'   => $request->komentar,
            'bersih' => strip_tags($request->komentar),
        ]);
    }
}
