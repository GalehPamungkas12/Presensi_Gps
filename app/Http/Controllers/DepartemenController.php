<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index(Request $request)
    {
        $query = Departemen::query();

        if ($request->filled('search')) {
            $query->where('kode_dept', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_dept', 'like', '%' . $request->search . '%');
        }

        $departemen = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('departemen.index', compact('departemen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_dept' => 'required|string|max:10|unique:departemen,kode_dept',
            'nama_dept' => 'required|string|max:255',
        ]);

        Departemen::create([
            'kode_dept' => $request->kode_dept,
            'nama_dept' => $request->nama_dept,
        ]);

        return redirect()->route('admin.departemen.index')->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function edit($kode_dept) // Ubah parameter menjadi kode_dept
    {
        $departemen = Departemen::findOrFail($kode_dept);

        return view('departemen.edit', compact('departemen'));
    }

    public function update(Request $request, $kode_dept) // Ubah parameter menjadi kode_dept
    {
        $departemen = Departemen::findOrFail($kode_dept);

        $request->validate([
            'kode_dept' => 'required|string|max:10|unique:departemen,kode_dept,' . $departemen->kode_dept . ',kode_dept',
            'nama_dept' => 'required|string|max:255',
        ]);

        $departemen->update([
            'kode_dept' => $request->kode_dept,
            'nama_dept' => $request->nama_dept,
        ]);

        return redirect()->route('admin.departemen.index')->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroy($kode_dept) // Ubah parameter menjadi kode_dept
    {
        $departemen = Departemen::findOrFail($kode_dept);
        $departemen->delete();

        return redirect()->route('admin.departemen.index')->with('success', 'Departemen berhasil dihapus.');
    }
}