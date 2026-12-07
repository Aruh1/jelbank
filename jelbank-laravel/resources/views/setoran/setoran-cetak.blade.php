@use('App\Support\Format')
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Setoran</title>
  <style>
    body { font-family: "DejaVu Sans", sans-serif; font-size: 10pt; color: #16302A; }
    .merek { font-size: 9pt; font-weight: bold; letter-spacing: 2pt; color: #2F6B4F; margin: 0; }
    h1 { font-size: 16pt; margin: 2pt 0 10pt; color: #1F4D38; }
    .info { width: 100%; margin-bottom: 12pt; border-collapse: collapse; }
    .info td { padding: 1pt 0; font-size: 9.5pt; }
    .info .label { width: 80pt; color: #4C5B54; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th { background: #1F4D38; color: #FFFFFF; text-align: left; padding: 6pt; font-size: 9pt; }
    table.data td { padding: 5pt 6pt; border-bottom: 0.5pt solid #D9E1D6; font-size: 9pt; }
    .num { text-align: right; }
    .total td { font-weight: bold; border-top: 1.2pt solid #1F4D38; border-bottom: 0; }
    .kosong { text-align: center; color: #4C5B54; padding: 14pt; }
    .catatan { margin-top: 14pt; font-size: 8pt; color: #4C5B54; }
  </style>
</head>
<body>

  <p class="merek">JELBANK</p>
  <h1>Laporan Setoran Minyak Jelantah</h1>

  <table class="info">
    <tr><td class="label">Nama</td><td>: {{ $akun->nama }}</td></tr>
    <tr><td class="label">Email</td><td>: {{ $akun->email }}</td></tr>
    <tr><td class="label">Saldo aktif</td><td>: {{ Format::rupiah($akun->saldo) }}</td></tr>
    <tr><td class="label">Dicetak</td><td>: {{ Format::tanggalIndo($dicetak) }}, {{ $dicetak->format('H:i') }} WIB</td></tr>
  </table>

  <table class="data">
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>No. Transaksi</th>
      <th>Jenis</th>
      <th class="num">Volume</th>
      <th class="num">Saldo Masuk</th>
      <th>Status</th>
    </tr>

    @forelse ($daftar as $baris)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $baris->tanggal_indo }}</td>
        <td>{{ $baris->no_transaksi }}</td>
        <td>{{ $baris->nama_jenis }}</td>
        <td class="num">{{ $baris->volume_teks }} L</td>
        <td class="num">{{ $baris->saldo_rupiah }}</td>
        <td>{{ $baris->status }}</td>
      </tr>
    @empty
      <tr><td colspan="7" class="kosong">Belum ada setoran.</td></tr>
    @endforelse

    @if ($daftar->isNotEmpty())
      <tr class="total">
        <td colspan="4">Total {{ $daftar->count() }} setoran</td>
        <td class="num">{{ Format::liter($daftar->sum('volume')) }} L</td>
        <td class="num">{{ Format::rupiah($daftar->sum('saldo_masuk')) }}</td>
        <td></td>
      </tr>
    @endif
  </table>

  <p class="catatan">Dokumen ini dibuat otomatis oleh sistem JELBANK (Sistem ATM Minyak Jelantah Berbasis Web).</p>

</body>
</html>
