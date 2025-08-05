<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Redirect jika user belum login.
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            // Jika akses panel admin
            if ($request->is('panel') || $request->is('panel/*')) {
                return route('loginadmin'); // Redirect ke login admin
            }

            // Default redirect untuk karyawan
            return route('login');
        }
    }
}
