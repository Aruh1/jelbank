<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Controller pendaftaran akun nasabah.
// Pengganti register.php dan register-proses.php di versi PHP native.
class RegisterController extends Controller
{
    // Menampilkan form daftar
    public function showForm()
    {
        return view('auth.register');
    }

    // Memvalidasi isian lalu menyimpan nasabah baru ke tb_nasabah (CREATE)
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:50'],
            'email'    => ['required', 'email', 'max:50', Rule::unique('tb_nasabah', 'email')],
            'hp'       => ['required', 'regex:/^[0-9+\- ]{8,20}$/'],
            'password' => ['required', 'min:8', 'confirmed'],
            'setuju'   => ['accepted'],
        ], [
            'nama.required'      => 'Semua kolom wajib diisi.',
            'nama.max'           => 'Nama dan email maksimal 50 karakter.',
            'email.required'     => 'Semua kolom wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.max'          => 'Nama dan email maksimal 50 karakter.',
            'email.unique'       => 'Email ini sudah terdaftar. Silakan masuk atau pakai email lain.',
            'hp.required'        => 'Semua kolom wajib diisi.',
            'hp.regex'           => 'Nomor HP hanya boleh berisi angka, 8 sampai 20 karakter.',
            'password.required'  => 'Semua kolom wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Kata sandi dan konfirmasi kata sandi tidak sama.',
            'setuju.accepted'    => 'Setujui syarat dan ketentuan JELBANK dulu.',
        ]);

        // Kata sandi diisi apa adanya, cast "hashed" di model Nasabah yang mengubahnya jadi hash
        Nasabah::create([
            'nama'       => $data['nama'],
            'email'      => $data['email'],
            'password'   => $data['password'],
            'no_hp'      => $data['hp'],
            'saldo'      => 0,
            'tgl_daftar' => now('Asia/Jakarta')->toDateString(),
        ]);

        return redirect('/login')->with('sukses', 'Registrasi berhasil. Silakan masuk dengan akun barumu.');
    }
}
