<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk Setoran</title>
  <style>
    body { font-family: "DejaVu Sans", sans-serif; font-size: 9.5pt; color: #16302A; }
    .merek { text-align: center; font-size: 13pt; font-weight: bold; letter-spacing: 3pt; color: #1F4D38; margin: 0; }
    .sub { text-align: center; font-size: 8.5pt; color: #4C5B54; margin: 2pt 0 10pt; }
    hr { border: 0; border-top: 1pt dashed #4C5B54; margin: 8pt 0; }
    table { width: 100%; border-collapse: collapse; }
    td { padding: 3pt 0; vertical-align: top; }
    td.nilai { text-align: right; }
    .total td { font-size: 11pt; font-weight: bold; color: #1F4D38; padding-top: 6pt; }
    .pusat { text-align: center; font-size: 8.5pt; color: #4C5B54; margin: 4pt 0 0; }
  </style>
</head>
<body>

  <p class="merek">JELBANK</p>
  <p class="sub">Struk Setoran Minyak Jelantah</p>
  <hr>
  <table>
    <tr><td>Nasabah</td><td class="nilai">{{ $akun->nama }}</td></tr>
    <tr><td>Tanggal</td><td class="nilai">{{ $setoran->tanggal_indo }}</td></tr>
    <tr><td>Jenis</td><td class="nilai">{{ $setoran->nama_jenis }}</td></tr>
    <tr><td>Volume</td><td class="nilai">{{ $setoran->volume_teks }} Liter</td></tr>
    <tr><td>Harga / Liter</td><td class="nilai">{{ $setoran->harga_liter_rupiah }}</td></tr>
    <tr><td>Status</td><td class="nilai">{{ $setoran->status }}</td></tr>
  </table>
  <hr>
  <table>
    <tr class="total"><td>Saldo masuk</td><td class="nilai">{{ $setoran->saldo_rupiah }}</td></tr>
  </table>
  <hr>
  <p class="pusat">No. Transaksi {{ $setoran->no_transaksi }}</p>
  <p class="pusat">Terima kasih sudah menyetor minyak jelantah.</p>

</body>
</html>
