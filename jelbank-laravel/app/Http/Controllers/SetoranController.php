<?php

namespace App\Http\Controllers;

use App\Models\JenisMinyak;
use App\Models\Nasabah;
use App\Models\Setoran;
use App\Support\Format;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use RuntimeException;

// Controller CRUD setoran minyak jelantah, ditambah report PDF (dompdf).
// Pengganti setoran.php, setoran-entry.php, setoran-edit.php, setoran-hapus.php,
// setoran-proses.php, setoran-cetak.php, dan setoran-struk.php di versi PHP native.
// Setiap perubahan setoran juga menyesuaikan saldo nasabah (tb_nasabah).
// Keduanya dikerjakan dalam satu transaksi database: kalau salah satu gagal, semuanya dibatalkan.
class SetoranController extends Controller
{
    // Penanda untuk membatalkan transaksi kalau saldo tidak cukup
    private const SALDO_KURANG = 'saldo-kurang';

    // READ: semua setoran milik nasabah yang sedang login, yang terbaru di atas
    public function index()
    {
        $daftar = Auth::user()->setoran()
            ->with('jenis')
            ->orderByDesc('tanggal')
            ->orderByDesc('id_setoran')
            ->get();

        $totalVolume = $daftar->sum('volume');
        $totalSaldo = $daftar->sum('saldo_masuk');

        return view('setoran.setoran', compact('daftar', 'totalVolume', 'totalSaldo'));
    }

    // CREATE (langkah 1): form tambah setoran
    public function create()
    {
        return view('setoran.setoran-entry', [
            'daftarJenis' => JenisMinyak::orderBy('id_jenis')->get(),
        ]);
    }

    // CREATE (langkah 2): validasi, hitung saldo masuk, simpan setoran, tambah saldo nasabah.
    // Dipakai oleh form di halaman Tambah setoran dan form Setor di dashboard.
    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $dariDashboard = $request->input('dari') === 'dashboard';

        // Harga per liter diambil dari database, bukan dari form, supaya tidak bisa diubah-ubah
        $jenis = JenisMinyak::findOrFail($data['jenis']);

        // Nilai tukar otomatis: volume x harga per liter
        $volume = round((float) $data['volume'], 2);
        $saldoMasuk = (int) round($volume * $jenis->harga_per_liter);

        try {
            $setoran = DB::transaction(function () use ($jenis, $volume, $saldoMasuk) {
                $setoran = Auth::user()->setoran()->create([
                    'id_jenis'     => $jenis->id_jenis,
                    'no_transaksi' => $this->buatNomorTransaksi(),
                    'volume'       => $volume,
                    'saldo_masuk'  => $saldoMasuk,
                    'tanggal'      => now('Asia/Jakarta')->toDateString(),
                    'status'       => 'Berhasil',
                ]);

                $this->ubahSaldo($saldoMasuk);

                return $setoran;
            });
        } catch (RuntimeException $e) {
            return $this->gagal($e);
        }

        $pesan = 'Setoran berhasil. Saldo masuk ' . Format::rupiah($saldoMasuk)
            . ' (No. ' . $setoran->no_transaksi . ').';

        return redirect($dariDashboard ? '/dashboard#struk' : '/setoran')->with('sukses', $pesan);
    }

    // UPDATE (langkah 1): form ubah dengan data lama
    public function edit($id)
    {
        $setoran = $this->temukan($id);
        if (!$setoran) {
            return $this->tidakDitemukan();
        }

        return view('setoran.setoran-edit', [
            'setoran'     => $setoran,
            'daftarJenis' => JenisMinyak::orderBy('id_jenis')->get(),
        ]);
    }

    // UPDATE (langkah 2): hitung ulang saldo masuk, lalu sesuaikan saldo nasabah sebesar selisihnya
    public function update(Request $request, $id)
    {
        if (!$this->temukan($id)) {
            return $this->tidakDitemukan();
        }

        $data = $this->validasi($request);
        $jenis = JenisMinyak::findOrFail($data['jenis']);
        $volume = round((float) $data['volume'], 2);
        $saldoBaru = (int) round($volume * $jenis->harga_per_liter);

        try {
            $hasil = DB::transaction(function () use ($id, $jenis, $volume, $saldoBaru) {
                // Baris dikunci (FOR UPDATE) supaya tidak berubah di tengah proses
                $setoran = Auth::user()->setoran()->whereKey($id)->lockForUpdate()->first();
                if (!$setoran) {
                    return null;
                }

                $selisih = $saldoBaru - $setoran->saldo_masuk;

                $setoran->update([
                    'id_jenis'    => $jenis->id_jenis,
                    'volume'      => $volume,
                    'saldo_masuk' => $saldoBaru,
                ]);

                $this->ubahSaldo($selisih);

                return $setoran;
            });
        } catch (RuntimeException $e) {
            return $this->gagal($e);
        }

        if (!$hasil) {
            return $this->tidakDitemukan();
        }

        return redirect('/setoran')->with(
            'sukses',
            'Setoran ' . $hasil->no_transaksi . ' berhasil diubah. Saldo masuk sekarang ' . Format::rupiah($saldoBaru) . '.'
        );
    }

    // DELETE (langkah 1): halaman konfirmasi Ya atau Batal
    public function delete($id)
    {
        $setoran = $this->temukan($id);
        if (!$setoran) {
            return $this->tidakDitemukan();
        }

        return view('setoran.setoran-hapus', compact('setoran'));
    }

    // DELETE (langkah 2): hapus setoran, lalu kurangi saldo nasabah sebesar saldo masuknya
    public function destroy($id)
    {
        try {
            $hasil = DB::transaction(function () use ($id) {
                // Pencarian lewat relasi mencegah nasabah menghapus setoran milik orang lain
                $setoran = Auth::user()->setoran()->whereKey($id)->lockForUpdate()->first();
                if (!$setoran) {
                    return null;
                }

                $setoran->delete();
                $this->ubahSaldo(-$setoran->saldo_masuk);

                return $setoran;
            });
        } catch (RuntimeException $e) {
            return $this->gagal($e);
        }

        if (!$hasil) {
            return $this->tidakDitemukan();
        }

        return redirect('/setoran')->with(
            'sukses',
            'Setoran ' . $hasil->no_transaksi . ' berhasil dihapus. Saldo berkurang ' . Format::rupiah($hasil->saldo_masuk) . '.'
        );
    }

    // REPORT: seluruh setoran milik nasabah yang login menjadi file PDF (dompdf).
    // Setoran dari yang paling lama ke terbaru supaya mudah dibaca sebagai laporan.
    public function cetak()
    {
        $akun = Auth::user();

        $daftar = $akun->setoran()
            ->with('jenis')
            ->orderBy('tanggal')
            ->orderBy('id_setoran')
            ->get();

        $dicetak = now('Asia/Jakarta');
        $pdf = Pdf::loadView('setoran.setoran-cetak', compact('akun', 'daftar', 'dicetak'))
            ->setPaper('a4', 'portrait');

        // stream() menampilkan PDF di browser. Ganti dengan download() kalau ingin langsung diunduh.
        return $pdf->stream('laporan-setoran.pdf');
    }

    // REPORT: struk satu setoran menjadi file PDF berukuran A6
    public function struk($id)
    {
        $setoran = $this->temukan($id);
        if (!$setoran) {
            return $this->tidakDitemukan();
        }

        $akun = Auth::user();
        $pdf = Pdf::loadView('setoran.setoran-struk', compact('akun', 'setoran'))
            ->setPaper('a6', 'portrait');

        return $pdf->stream('struk-' . $setoran->no_transaksi . '.pdf');
    }

    // Mencari setoran lewat relasi milik nasabah yang login,
    // jadi nasabah tidak bisa membuka atau mengubah data milik orang lain.
    private function temukan($id): ?Setoran
    {
        return Auth::user()->setoran()->with('jenis')->whereKey($id)->first();
    }

    private function tidakDitemukan(): RedirectResponse
    {
        return redirect('/setoran')->with('error', 'Data setoran tidak ditemukan.');
    }

    // Pesan error untuk kegagalan di dalam transaksi database
    private function gagal(RuntimeException $e): RedirectResponse
    {
        $pesan = $e->getMessage() === self::SALDO_KURANG
            ? 'Saldo tidak cukup untuk perubahan ini, jadi data tidak diubah.'
            : 'Terjadi kesalahan pada server. Silakan coba lagi.';

        return redirect('/setoran')->with('error', $pesan);
    }

    // Menambah (selisih positif) atau mengurangi (selisih negatif) saldo nasabah.
    // Syarat saldo + selisih >= 0 menjaga saldo tidak pernah minus.
    private function ubahSaldo(int $selisih): void
    {
        if ($selisih === 0) {
            return;
        }

        $terubah = Nasabah::where('id_nasabah', Auth::id())
            ->whereRaw('saldo + ? >= 0', [$selisih])
            ->increment('saldo', $selisih);

        if ($terubah !== 1) {
            throw new RuntimeException(self::SALDO_KURANG);
        }
    }

    // Nomor transaksi dibuat otomatis, contoh: JB-261130-0182. Dicoba ulang kalau kembar.
    private function buatNomorTransaksi(): string
    {
        for ($percobaan = 0; $percobaan < 5; $percobaan++) {
            $nomor = 'JB-' . now('Asia/Jakarta')->format('ymd') . '-'
                . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

            if (!Setoran::where('no_transaksi', $nomor)->exists()) {
                return $nomor;
            }
        }

        throw new RuntimeException('Nomor transaksi gagal dibuat.');
    }

    // Aturan validasi untuk tambah dan ubah.
    // Kalau gagal, Laravel otomatis kembali ke form dengan pesan error dan isian lama.
    private function validasi(Request $request): array
    {
        // Volume boleh ditulis dengan koma (2,5). Diubah jadi titik sebelum divalidasi.
        $request->merge(['volume' => str_replace(',', '.', trim((string) $request->input('volume')))]);

        return $request->validate([
            'jenis'  => ['required', Rule::exists('tb_jenis_minyak', 'id_jenis')],
            'volume' => ['required', 'numeric', 'min:0.5', 'max:100'],
        ], [
            'jenis.required' => 'Pilih jenis minyak dari daftar.',
            'jenis.exists'   => 'Pilih jenis minyak dari daftar.',
            'volume.required' => 'Volume harus berupa angka antara 0,5 dan 100 liter.',
            'volume.numeric'  => 'Volume harus berupa angka antara 0,5 dan 100 liter.',
            'volume.min'      => 'Volume harus berupa angka antara 0,5 dan 100 liter.',
            'volume.max'      => 'Volume harus berupa angka antara 0,5 dan 100 liter.',
        ]);
    }
}
