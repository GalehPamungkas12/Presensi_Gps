<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $table = 'presensi';

    protected $fillable = [
        'nik',
        'tgl_presensi',
        'jam_in',
        'jam_out',
        'foto_in',
        'foto_out',
        'lokasi_in',
        'lokasi_out',
    ];

    public $timestamps = false;

    /**
     * Relasi ke Karyawan.
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'nik', 'nik');
    }

    /**
     * Casts untuk format tanggal dan waktu.
     */
    protected $casts = [
        'tgl_presensi' => 'date:Y-m-d',
        'jam_in'       => 'datetime:H:i:s',
        'jam_out'      => 'datetime:H:i:s',
    ];
}
