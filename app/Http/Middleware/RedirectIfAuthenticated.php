<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Jika guard adalah user (admin)
                if ($guard === 'user') {
                    return redirect(RouteServiceProvider::HOMEADMIN); // /panel/dashboardadmin
                }

                // Jika guard adalah karyawan
                if ($guard === 'karyawan') {
                    return redirect(RouteServiceProvider::HOME); // /dashboard
                }

                // Jika guard tidak disebutkan tapi tetap login
                return redirect(RouteServiceProvider::HOME); // fallback default
            }
        }

        return $next($request);
    }
}
