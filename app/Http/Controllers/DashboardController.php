<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil tanggal hari ini
        $hariini = Carbon::now()->format('Y-m-d');

        // Ambil NIK dari user yang login
        $nik = Auth::guard('karyawan')->user()->nik;

        // Ambil presensi hari ini
        $presensihariini = DB::table('presensi')
            ->where('nik', $nik)
            ->where('tgl_presensi', $hariini)
            ->first();

        // Ambil bulan dan tahun sekarang
        $bulanini = date('m');
        $tahunini = date('Y');

        // Ambil histori presensi bulan ini
        $historybulanini = DB::table('presensi')
            ->where('nik', $nik)
            ->whereMonth('tgl_presensi', $bulanini)
            ->whereYear('tgl_presensi', $tahunini)
            ->orderBy('tgl_presensi', 'desc')
            ->get();

        // Hitung jumlah hadir, izin, sakit, dan telat
        $rekappresensi = DB::table('presensi')
            ->selectRaw('
                COUNT(nik) as jmlhadir,
                SUM(IF(status = "Izin", 1, 0)) as jmlizin,
                SUM(IF(status = "Sakit", 1, 0)) as jmlsakit,
                SUM(IF(jam_in > "07:00", 1, 0)) as jmlterlambat
            ')
            ->where('nik', $nik)
            ->whereMonth('tgl_presensi', $bulanini)
            ->whereYear('tgl_presensi', $tahunini)
            ->first();

        // Hitung jumlah izin dan sakit dari pengajuan_izin
        $rekapizin = DB::table('pengajuan_izin')
            ->selectRaw('
                SUM(IF(status = "i", 1, 0)) as jmlizin,
                SUM(IF(status = "s", 1, 0)) as jmlsakit
            ')
            ->where('nik', $nik)
            ->whereMonth('tgl_izin', $bulanini)
            ->whereYear('tgl_izin', $tahunini)
            ->first();

        // Nama-nama bulan
        $namabulan = [
            "", "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        // Ambil leaderboard hari ini
        $leaderboard = DB::table('presensi')
            ->join('karyawan', 'presensi.nik', '=', 'karyawan.nik')
            ->where('tgl_presensi', $hariini)
            ->orderBy('jam_in')
            ->get();

        // Kirim ke view
        return view('dashboard.dashboard', compact(
            'presensihariini',
            'historybulanini',
            'namabulan',
            'bulanini',
            'tahunini',
            'rekappresensi',
            'rekapizin',
            'leaderboard'
        ));
    }

    public function dashboardadmin()
    {
        // Ambil data admin yang sedang login
        $admin = Auth::guard('user')->user();

        // Ambil tanggal hari ini
        $hariini = Carbon::now()->format('Y-m-d');

        // Ambil rekap presensi (semua karyawan)
        $rekappresensi = DB::table('presensi')
            ->selectRaw('
                COUNT(nik) as jmlhadir,
                SUM(IF(jam_in > "07:00", 1, 0)) as jmlterlambat
            ')
            ->where('tgl_presensi', $hariini)
            ->first();

        // Ambil rekap izin dan sakit yang sudah disetujui
        $rekapizin = DB::table('pengajuan_izin')
            ->selectRaw('
                SUM(IF(status = "i", 1, 0)) as jmlizin,
                SUM(IF(status = "s", 1, 0)) as jmlsakit
            ')
            ->where('tgl_izin', $hariini)
            ->where('status_approved', 1)
            ->first();

        return view('dashboard.dashboardadmin', compact('admin', 'rekappresensi', 'rekapizin'));
    }
}
