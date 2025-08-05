<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use App\Models\Karyawan;
use App\Models\Departemen;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::with('departemen');

        if ($request->filled('nama_karyawan')) {
            $query->where('nama_lengkap', 'like', '%'.$request->nama_karyawan.'%');
        }

        if ($request->filled('kode_dept')) {
            $query->where('kode_dept', $request->kode_dept);
        }

        $karyawan = $query->paginate(10);
        $departemen = Departemen::all();

        return view('karyawan.index', compact('karyawan','departemen'));
    }

    public function store(Request $request)
{
    $nik = $request->nik;
    $nama_lengkap = $request->nama_lengkap;
    $jabatan = $request->jabatan;
    $no_hp = $request->no_hp;
    $kode_dept = $request->kode_dept;
    $password = Hash::make('12345');

    $karyawan = DB::table('karyawan')->where('nik', $nik)->first();

    if ($request->hasFile('foto')) {
        $foto = $nik . "." . $request->file('foto')->getClientOriginalExtension();
    } else {
        $foto = null;
    }

    try {
        $data = [
            'nik'            => $nik,
            'nama_lengkap'   => $nama_lengkap,
            'jabatan'        => $jabatan,
            'no_hp'          => $no_hp,
            'kode_dept'      => $kode_dept,
            'foto'           => $foto,
            'password'       => $password,
            'remember_token' => '', // string kosong sesuai kolom NOT NULL
            'created_at'     => now(),
            'updated_at'     => now(),
        ];

        $simpan = DB::table('karyawan')->insert($data);

        if ($simpan) {
            if ($request->hasFile('foto')) {
                $folderPath = "public/uploads/karyawan/";
                $request->file('foto')->storeAs($folderPath, $foto);
            }
            return Redirect::back()->with(['success' => 'Data Berhasil Disimpan']);
        }
    } catch (\Exception $e) {
        return Redirect::back()->with(['error' => 'Data Gagal Disimpan: ' . $e->getMessage()]);
    }
}

public function edit($nik)
{
    $karyawan = Karyawan::findOrFail($nik);
    $departemen = Departemen::all(); // jika diperlukan di form
    return view('karyawan.edit', compact('karyawan', 'departemen'));
}

public function update(Request $request, $nik)
{
    $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'jabatan'      => 'required|string|max:100',
        'kode_dept'    => 'required|string|max:10',
        'no_hp'        => 'required|string|max:20',
        'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $karyawan = Karyawan::findOrFail($nik);

    $karyawan->nama_lengkap = $request->nama_lengkap;
    $karyawan->jabatan      = $request->jabatan;
    $karyawan->kode_dept    = $request->kode_dept;
    $karyawan->no_hp        = $request->no_hp;

    // Jika ada foto baru diupload
    if ($request->hasFile('foto')) {
        $foto = $request->file('foto')->store('uploads/karyawan', 'public');
        $karyawan->foto = basename($foto);
    }

    $karyawan->save();

    return redirect()->route('admin.karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
}

}
