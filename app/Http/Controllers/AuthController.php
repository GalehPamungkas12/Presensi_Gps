<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Proses login untuk karyawan
     */
    public function proseslogin(Request $request)
    {
        $credentials = $request->validate([
            'nik' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('karyawan')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withInput()->with([
            'warning' => 'NIK atau password salah.',
        ]);
    }

    /**
     * Logout untuk karyawan
     */
    public function proseslogout(Request $request)
    {
        Auth::guard('karyawan')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Proses login untuk admin
     */
    public function prosesloginadmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('user')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/panel/dashboardadmin');
        }

        return redirect('/panel/login')->withInput()->with([
            'warning' => 'Email atau password salah.',
        ]);
    }

    /**
     * Logout untuk admin
     */
    public function proseslogoutadmin(Request $request)
    {
        Auth::guard('user')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/panel/login');
    }
}
