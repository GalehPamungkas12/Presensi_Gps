<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonPeriod;
use Carbon\Carbon;

class PresensiController extends Controller
{
    public function create()
    {
        $hariIni = date("Y-m-d");
        $nik = Auth::guard('karyawan')->user()->nik;

        $presensihariini = Presensi::where('tgl_presensi', $hariIni)
            ->where('nik', $nik)
            ->first();

        $statusabsen = 'in';
        if ($presensihariini) {
            if ($presensihariini->jam_out === null) {
                $statusabsen = 'out';
            } else {
                $statusabsen = 'done';
            }
        }

        return view('presensi.create', compact('statusabsen', 'presensihariini'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $nik = Auth::guard('karyawan')->user()->nik;
            $tglPresensi = date("Y-m-d");
            $jamSekarang = date("H:i:s");
            $lokasi = $request->lokasi;
            $image = $request->image;

            if (!$lokasi || strpos($lokasi, ',') === false) {
                DB::rollBack();
                return response()->json(['status' => 1, 'message' => 'Lokasi tidak valid']);
            }

            [$latUser, $longUser] = array_map('floatval', explode(',', $lokasi));
            $latKantor = -6.356780899940392;
            $longKantor = 106.83411287558384;
            $radiusMaks = 800;

            $radius = round($this->haversineDistance($latKantor, $longKantor, $latUser, $longUser));
            if ($radius > $radiusMaks) {
                DB::rollBack();
                return response()->json(['status' => 1, 'message' => "Diluar radius kantor ({$radius} m)"]);
            }

            $imageParts = explode(';base64,', $image);
            if (count($imageParts) < 2) {
                DB::rollBack();
                return response()->json(['status' => 1, 'message' => 'Format gambar tidak valid']);
            }

            $imageBase64 = base64_decode($imageParts[1]);
            if ($imageBase64 === false) {
                DB::rollBack();
                return response()->json(['status' => 1, 'message' => 'Gagal decode gambar']);
            }

            $fileName = $nik . "-" . $tglPresensi . "-" . time() . ".png";
            $filePath = "uploads/absensi/" . $fileName;
            Storage::disk('public')->put($filePath, $imageBase64);

            $presensi = Presensi::lockForUpdate()
                ->where('tgl_presensi', $tglPresensi)
                ->where('nik', $nik)
                ->first();

            if (!$presensi) {
                $jamMasuk = "07:00:00";
                if ($jamSekarang < $jamMasuk) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 1,
                        'message' => 'Absen masuk hanya bisa dilakukan setelah jam 07:00'
                    ]);
                }

                $sudahAda = Presensi::where('tgl_presensi', $tglPresensi)
                    ->where('nik', $nik)
                    ->exists();

                if ($sudahAda) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 1,
                        'message' => 'Anda sudah melakukan absen masuk hari ini'
                    ]);
                }

                Presensi::create([
                    'nik' => $nik,
                    'tgl_presensi' => $tglPresensi,
                    'jam_in' => $jamSekarang,
                    'foto_in' => $fileName,
                    'lokasi_in' => $lokasi,
                ]);

                DB::commit();
                return response()->json([
                    'status' => 0,
                    'message' => 'Absen masuk berhasil. Selamat bekerja!',
                    'type' => 'in',
                    'redirect' => route('dashboard')
                ]);
            }

            if ($presensi->jam_in && $presensi->jam_out === null) {
                $jamPulang = "17:00:00";
                if ($jamSekarang < $jamPulang) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 1,
                        'message' => 'Absen pulang hanya bisa dilakukan setelah jam 17:00'
                    ]);
                }

                $presensiTerbaru = Presensi::where('tgl_presensi', $tglPresensi)
                    ->where('nik', $nik)
                    ->whereNotNull('jam_out')
                    ->exists();

                if ($presensiTerbaru) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 1,
                        'message' => 'Anda sudah melakukan absen pulang hari ini'
                    ]);
                }

                $presensi->update([
                    'jam_out' => $jamSekarang,
                    'foto_out' => $fileName,
                    'lokasi_out' => $lokasi,
                ]);

                DB::commit();
                return response()->json([
                    'status' => 0,
                    'message' => 'Absen pulang berhasil. Hati-hati di jalan!',
                    'type' => 'out',
                    'redirect' => route('dashboard')
                ]);
            }

            DB::rollBack();
            return response()->json([
                'status' => 1,
                'message' => 'Anda sudah melakukan absen masuk dan pulang hari ini'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 1,
                'message' => 'Kesalahan server: ' . $e->getMessage()
            ]);
        }
    }

    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;
        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);
        $a = pow(sin($latDelta / 2), 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * pow(sin($lonDelta / 2), 2);
        $c = 2 * asin(sqrt($a));
        return $c * $earthRadius;
    }

    public function editprofile()
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $karyawan = Karyawan::where('nik', $nik)->first();
        return view('presensi.editprofile', compact('karyawan'));
    }

    public function updateprofile(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $karyawan = Karyawan::where('nik', $nik)->first();

        $data = [
            'nama_lengkap' => $request->nama_lengkap ?: $karyawan->nama_lengkap,
            'no_hp' => $request->no_hp ?: $karyawan->no_hp,
            'foto' => $karyawan->foto
        ];

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $nik . '.' . $request->file('foto')->getClientOriginalExtension();
        }

        try {
            Karyawan::where('nik', $nik)->update($data);

            if ($request->hasFile('foto')) {
                $request->file('foto')->storeAs('public/uploads/karyawan', $data['foto']);
            }

            $updatedUser = Karyawan::where('nik', $nik)->first();
            Auth::guard('karyawan')->setUser($updatedUser);

            return Redirect::back()->with(['success' => 'Data Berhasil Diupdate']);
        } catch (\Exception $e) {
            return Redirect::back()->with(['error' => 'Update gagal: ' . $e->getMessage()]);
        }
    }

    public function history()
    {
        $namabulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        return view('presensi.history', compact('namabulan'));
    }

    public function gethistory(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $nik = Auth::guard('karyawan')->user()->nik;

        $history = DB::table('presensi')
            ->whereRaw('MONTH(tgl_presensi) = ?', [$bulan])
            ->whereRaw('YEAR(tgl_presensi) = ?', [$tahun])
            ->where('nik', $nik)
            ->orderBy('tgl_presensi', 'asc')
            ->get();

        return view('presensi.gethistory', ['histori' => $history]);
    }

    public function izin()
    {
        $nik = Auth::guard('karyawan')->user()->nik;

        $dataIzin = DB::table('pengajuan_izin')
            ->where('nik', $nik)
            ->orderBy('tgl_izin', 'desc')
            ->get();

        return view('presensi.izin', compact('dataIzin'));
    }

    public function buatizin()
    {
        return view('presensi.buatizin');
    }

    public function storeizin(Request $request)
    {
        $request->validate([
            'tgl_izin' => 'required',
            'status' => 'required|in:i,s',
            'keterangan' => 'required|string|max:255',
            'bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $nik = Auth::guard('karyawan')->user()->nik;
        $tanggal = explode(' - ', $request->tgl_izin);
        $tanggalAwal = $tanggal[0];
        $tanggalAkhir = $tanggal[1] ?? $tanggal[0];

        $tglIzinRange = CarbonPeriod::create($tanggalAwal, $tanggalAkhir);

        foreach ($tglIzinRange as $tgl) {
            $namaFile = null;

            if ($request->hasFile('bukti')) {
                $file = $request->file('bukti');
                $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/uploads/bukti', $namaFile);
            }

            DB::table('pengajuan_izin')->insert([
                'nik' => $nik,
                'tgl_izin' => $tgl->format('Y-m-d'),
                'status' => $request->status,
                'keterangan' => $request->keterangan,
                'bukti' => $namaFile,
                'status_approved' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('presensi.izin')->with('success', 'Pengajuan izin/sakit berhasil dikirim!');
    }

    public function monitoring(Request $request)
    {
        $tanggal = $request->tanggal ?? Carbon::today()->toDateString();

        $data = Presensi::with(['karyawan.departemen'])
            ->whereDate('tgl_presensi', $tanggal)
            ->orderBy('jam_in', 'asc')
            ->get();

        return view('presensi.monitoring', compact('data', 'tanggal'));
    }
}
