<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('siswa.auth.login');
    }

    public function login(Request $request)
    {
        // Ubah 'nisn' ke 'email' jika kolom login di tabel siswas menggunakan email
        $credentials = $request->validate([
            'nisn'     => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('siswa_web')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('siswa.dashboard'));
        }

        return back()
            ->withInput($request->only('nisn', 'remember'))
            ->withErrors([
                'nisn' => 'NISN atau kata sandi yang Anda masukkan salah.',
            ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('siswa_web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('siswa.login.form');
    }
}
