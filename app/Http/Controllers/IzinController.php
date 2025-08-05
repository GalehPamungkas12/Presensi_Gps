<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Izin;

class IzinController extends Controller
{
    public function index()
    {
        $data_izin = Izin::with('karyawan')->latest()->get();
        return view('admin.izin.index', compact('data_izin'));
    }

    public function approve($id)
    {
        $izin = Izin::findOrFail($id);
        $izin->status_approved = 1;
        $izin->save();

        return redirect()->back()->with('success', 'Izin berhasil disetujui.');
    }

    public function reject($id)
    {
        $izin = Izin::findOrFail($id);
        $izin->status_approved = 2;
        $izin->save();

        return redirect()->back()->with('success', 'Izin berhasil ditolak.');
    }
}
