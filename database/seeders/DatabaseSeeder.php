<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
      \App\Models\Presensi::create([
        'nik' => '12345',
        'tgl_presensi' => '2025-05-22',
        'jam_in' => '08:00:00',
        'foto_in' => 'foto12345.png',
        'lokasi_in' => '-6.200000,106.816666',
    ]);
    }
}
