<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Authentication Configuration
    |--------------------------------------------------------------------------
    |
    | Ini adalah pengaturan default untuk autentikasi, digunakan saat
    | tidak ada guard khusus yang disebutkan.
    |
    */

    'defaults' => [
        'guard' => 'user', // Gunakan 'user' (admin) sebagai default, ubah jika perlu
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Di sini kamu dapat menentukan semua guard autentikasi untuk aplikasi,
    | termasuk untuk admin dan karyawan.
    |
    | Driver yang didukung: "session", "token"
    |
    */

    'guards' => [
        'user' => [ // Guard untuk Admin (tabel users)
            'driver' => 'session',
            'provider' => 'users',
        ],

        'karyawan' => [ // Guard untuk Karyawan (tabel karyawans)
            'driver' => 'session',
            'provider' => 'karyawans',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | User providers mendefinisikan bagaimana pengguna diambil dari database.
    | Biasanya menggunakan model Eloquent.
    |
    */

    'providers' => [
        'users' => [ // Provider untuk admin
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'karyawans' => [ // Provider untuk karyawan
            'driver' => 'eloquent',
            'model' => App\Models\Karyawan::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Reset Passwords
    |--------------------------------------------------------------------------
    |
    | Jika kamu menggunakan fitur "lupa password", kamu bisa mengaturnya di sini.
    | Pastikan tabel reset password tersedia di database.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60, // Waktu berlaku link reset dalam menit
            'throttle' => 60,
        ],

        'karyawans' => [
            'provider' => 'karyawans',
            'table' => 'password_reset_tokens_karyawan', // Buat migrasi tabel ini jika perlu
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Berapa lama (dalam detik) sampai pengguna harus mengisi ulang password
    | setelah konfirmasi terakhir.
    |
    */

    'password_timeout' => 10800,

];
