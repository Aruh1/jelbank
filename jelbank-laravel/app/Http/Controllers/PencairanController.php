<?php

namespace App\Http\Controllers;

use App\Models\Pencairan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Controller CRUD metode pencairan.
// Pengganti pencairan.php, pencairan-entry.php, pencairan-edit.php,
// pencairan-hapus.php, dan pencairan-proses.php di versi PHP native.
class PencairanController extends Controller
{
    // READ: daftar metode pencairan milik nasabah yang sedang login.
    // Metode Utama ditampilkan paling atas.
    public function index()
    {
        $daftar = Auth::user()->pencairan()
            ->orderByRaw("status = 'Utama' DESC")
            ->orderBy('id_pencairan')
            ->get();

        return view('pencairan.pencairan', compact('daftar'));
    }

    // CREATE (langkah 1): menampilkan form tambah
    public function create()
    {
        return view('pencairan.pencairan-entry', [
            'daftarMetode' => Pencairan::daftarMetode(),
        ]);
    }

    // CREATE (langkah 2): memvalidasi isian lalu menyimpan ke database
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        // Transaksi dipakai karena ada dua perintah yang harus berhasil bersama
        DB::transaction(function () use ($data) {
            // Hanya boleh ada satu metode Utama: yang lama diturunkan jadi Aktif
            if ($data['status'] === 'Utama') {
                Auth::user()->pencairan()->where('status', 'Utama')->update(['status' => 'Aktif']);
            }

            Auth::user()->pencairan()->create($data);
        });

        return redirect('/pencairan')->with('sukses', 'Metode pencairan berhasil ditambahkan.');
    }

    // UPDATE (langkah 1): menampilkan form ubah dengan data lama
    public function edit($id)
    {
        $pencairan = $this->temukan($id);
        if (!$pencairan) {
            return $this->tidakDitemukan();
        }

        return view('pencairan.pencairan-edit', [
            'pencairan'    => $pencairan,
            'daftarMetode' => Pencairan::daftarMetode(),
        ]);
    }

    // UPDATE (langkah 2): memvalidasi isian lalu memperbarui database
    public function update(Request $request, $id)
    {
        $pencairan = $this->temukan($id);
        if (!$pencairan) {
            return $this->tidakDitemukan();
        }

        $data = $this->validasi($request, $pencairan->id_pencairan);

        DB::transaction(function () use ($pencairan, $data) {
            if ($data['status'] === 'Utama') {
                Auth::user()->pencairan()
                    ->where('status', 'Utama')
                    ->where('id_pencairan', '<>', $pencairan->id_pencairan)
                    ->update(['status' => 'Aktif']);
            }

            $pencairan->update($data);
        });

        return redirect('/pencairan')->with('sukses', 'Metode pencairan berhasil diubah.');
    }

    // DELETE (langkah 1): halaman konfirmasi Ya atau Batal
    public function delete($id)
    {
        $pencairan = $this->temukan($id);
        if (!$pencairan) {
            return $this->tidakDitemukan();
        }

        return view('pencairan.pencairan-hapus', compact('pencairan'));
    }

    // DELETE (langkah 2): menghapus data setelah dikonfirmasi
    public function destroy($id)
    {
        $pencairan = $this->temukan($id);
        if (!$pencairan) {
            return $this->tidakDitemukan();
        }

        $pencairan->delete();

        return redirect('/pencairan')->with('sukses', 'Metode pencairan berhasil dihapus.');
    }

    // REPORT: daftar metode pencairan milik nasabah yang login menjadi file PDF (dompdf).
    // Pola yang sama dengan fungsi cetak() di TransactionController pada modul.
    // Nomor tetap disamarkan di PDF supaya nomor rekening tidak tercetak utuh.
    public function cetak()
    {
        $akun = Auth::user();

        $daftar = $akun->pencairan()
            ->orderByRaw("status = 'Utama' DESC")
            ->orderBy('id_pencairan')
            ->get();

        $dicetak = now('Asia/Jakarta');
        $pdf = Pdf::loadView('pencairan.pencairan-cetak', compact('akun', 'daftar', 'dicetak'))
            ->setPaper('a4', 'portrait');

        // stream() menampilkan PDF di browser. Ganti dengan download() kalau ingin langsung diunduh.
        return $pdf->stream('laporan-pencairan.pdf');
    }

    // Mencari data lewat relasi milik nasabah yang login,
    // jadi nasabah tidak bisa membuka atau mengubah data milik orang lain.
    private function temukan($id): ?Pencairan
    {
        return Auth::user()->pencairan()->whereKey($id)->first();
    }

    private function tidakDitemukan(): RedirectResponse
    {
        return redirect('/pencairan')->with('error', 'Data metode pencairan tidak ditemukan.');
    }

    // Aturan validasi untuk tambah dan ubah.
    // Kalau gagal, Laravel otomatis kembali ke form dengan pesan error dan isian lama.
    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'metode' => ['required', Rule::in(Pencairan::semuaMetode())],
            'nomor'  => [
                'required',
                'regex:/^[0-9*xX][0-9*xX \-]{4,28}[0-9]$/',
                // Metode dan nomor yang sama tidak boleh tersimpan dua kali untuk nasabah yang sama
                Rule::unique('tb_pencairan', 'nomor')
                    ->where(fn ($query) => $query
                        ->where('id_nasabah', Auth::id())
                        ->where('metode', $request->input('metode')))
                    ->ignore($id, 'id_pencairan'),
            ],
            'status' => ['required', Rule::in(['Utama', 'Aktif'])],
        ], [
            'metode.required' => 'Pilih metode pencairan dari daftar.',
            'metode.in'       => 'Pilih metode pencairan dari daftar.',
            'nomor.required'  => 'Nomor rekening atau HP wajib diisi.',
            'nomor.regex'     => 'Nomor rekening atau HP tidak valid. Isi 6 sampai 30 karakter dan akhiri dengan angka.',
            'nomor.unique'    => 'Metode dengan nomor yang sama sudah tersimpan.',
            'status.required' => 'Status harus Utama atau Aktif.',
            'status.in'       => 'Status harus Utama atau Aktif.',
        ]);
    }
}
