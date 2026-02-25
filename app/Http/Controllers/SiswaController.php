<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index () {
        $siswa = DB::table('siswa')->get();

        return view('index', ['siswa' => $siswa]);
    }

    public function tambah () {

        return view('tambah');
    }

    public function store (Request $request) {
        DB::table('siswa')->Insert([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'nilai' => $request->nilai
        ]);

        return redirect('/crud');
    }

    public function edit ($id) {
        $siswa = DB::table('siswa')->where('id', $id)->get();
        return view('edit', ['siswa' => $siswa]);
    }

    public function update (Request $request) {
        DB::table('siswa')->where('id', $request->id)->update([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'nilai' => $request->nilai
        ]);

        return redirect('/crud');
    }
    
    public function hapus ($id) {
        DB::table('siswa')->where('id', $id)->delete();
        return redirect('/crud');
    }
}
