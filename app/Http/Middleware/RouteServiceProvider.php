<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Rute yang akan dipanggil setelah login berhasil.
     */
    public const HOME = '/dashboard'; // Untuk karyawan
    public const HOMEADMIN = '/panel/dashboardadmin'; // Untuk admin

    /**
     * Tempat untuk menetapkan binding route model, pola, dsb.
     */
    public function boot(): void
    {
        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));
        });
    }
}
