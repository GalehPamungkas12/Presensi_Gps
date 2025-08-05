<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class Karyawan extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'karyawan';
    protected $primaryKey = 'nik';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nik',
        'nama_lengkap',
        'kode_dept',
        'jabatan',
        'no_hp',
        'foto',
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /**
     * Hash password jika diberikan.
     */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    /**
     * Relasi ke Departemen.
     */
    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'kode_dept', 'kode_dept');
    }

    /**
     * Akses foto lengkap (url). Gunakan avatar default jika tidak ada foto.
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto && Storage::exists($this->foto)) {
            return Storage::url($this->foto);
        }

        // Default: avatar dari UI Avatars
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama_lengkap) . '&background=0D8ABC&color=fff';
    }
}