<?php

namespace App\Http\Controllers;

use App\Models\JenisMinyak;

// Controller halaman beranda (landing page).
// Pengganti index.php di versi PHP native.
class WelcomeController extends Controller
{
    // Menampilkan beranda. Tabel nilai tukar dan kalkulator memakai data tb_jenis_minyak.
    public function index()
    {
        $jenisMinyak = JenisMinyak::orderBy('id_jenis')->get();

        return view('welcome', compact('jenisMinyak'));
    }
}
