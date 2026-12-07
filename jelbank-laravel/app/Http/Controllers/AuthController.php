<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Controller login dan logout.
// Pengganti login.php, login-proses.php, dan logout.php di versi PHP native.
class AuthController extends Controller
{
    // Menampilkan form login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Mencocokkan email dan kata sandi dengan tb_nasabah lewat Auth::attempt()
    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email dan kata sandi wajib diisi.',
            'email.email'       => 'Format email belum benar.',
            'password.required' => 'Email dan kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($kredensial)) {
            // Ganti ID session setelah login supaya session lama tidak bisa dipakai orang lain
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        // Pesan sengaja dibuat sama, baik email tidak ada maupun kata sandi salah
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau kata sandi salah. Silakan coba lagi.']);
    }

    // Keluar: hapus login, kosongkan session, buat token CSRF baru, lalu kembali ke beranda
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
