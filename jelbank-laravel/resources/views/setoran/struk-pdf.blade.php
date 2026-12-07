<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Struk Setoran - {{ $setoran->no_transaksi }}</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
  h1 { font-size: 18px; margin: 0 0 16px; }
  table { width: 100%; border-collapse: collapse; }
  td { padding: 6px 0; border-bottom: 1px solid #ddd; }
  td:first-child { width: 35%; color: #555; }
  .total { font-size: 16px; font-weight: bold; margin-top: 16px; }
  .footer { margin-top: 24px; color: #666; }
</style>
</head>
<body>
  <h1>JELBANK — Struk Setoran</h1>
  <table>
    <tr><td>No. transaksi</td><td>{{ $setoran->no_transaksi }}</td></tr>
    <tr><td>Tanggal</td><td>{{ tanggalIndo($setoran->tanggal) }}</td></tr>
    <tr><td>Nasabah</td><td>{{ $setoran->nasabah?->nama }}</td></tr>
    <tr><td>Jenis minyak</td><td>{{ $setoran->jenis?->nama_jenis ?? '-' }}</td></tr>
    <tr><td>Volume</td><td>{{ formatLiter($setoran->volume) }} liter</td></tr>
    <tr><td>Status</td><td>{{ $setoran->status }}</td></tr>
  </table>
  <p class="total">Saldo masuk: {{ rupiah($setoran->saldo_masuk) }}</p>
  <p class="footer">Dicetak dari aplikasi JELBANK.</p>
</body>
</html>
