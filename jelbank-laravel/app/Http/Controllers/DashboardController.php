<?php

namespace App\Http\Controllers;

use App\Models\JenisMinyak;
use App\Models\Nasabah;
use Illuminate\Support\Facades\Auth;

// Controller halaman dashboard nasabah.
// Pengganti dashboard.php di versi PHP native.
class DashboardController extends Controller
{
    public function index()
    {
        $nasabah = Auth::user();

        // Lima setoran terbaru, yang terbaru di atas. Daftar lengkap ada di halaman /setoran.
        $riwayat = $nasabah->setoran()
            ->with('jenis')
            ->orderByDesc('tanggal')
            ->orderByDesc('id_setoran')
            ->limit(5)
            ->get();

        // Setoran paling atas menjadi struk terakhir
        $struk = $riwayat->first();

        // Ringkasan: total liter dan jumlah transaksi
        $jumlahSetoran = $nasabah->setoran()->count();
        $totalLiter = (float) $nasabah->setoran()->sum('volume');

        // Metode pencairan (yang utama ditampilkan paling atas)
        $daftarMetode = $nasabah->pencairan()
            ->orderByRaw("status = 'Utama' DESC")
            ->orderBy('id_pencairan')
            ->get();

        // Jenis minyak untuk pilihan di form setor
        $jenisMinyak = JenisMinyak::orderBy('id_jenis')->get();

        // Jumlah data untuk widget (jumlah baris di tiap tabel)
        $jumlahPencairan = $daftarMetode->count();
        $jumlahJenis = $jenisMinyak->count();
        $jumlahNasabah = Nasabah::count();

        return view('dashboard', compact(
            'nasabah', 'riwayat', 'struk', 'jumlahSetoran', 'totalLiter',
            'daftarMetode', 'jenisMinyak', 'jumlahPencairan', 'jumlahJenis', 'jumlahNasabah'
        ));
    }
}
