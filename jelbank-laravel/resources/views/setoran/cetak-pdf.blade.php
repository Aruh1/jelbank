<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Riwayat Setoran - JELBANK</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
  h1 { font-size: 18px; margin: 0 0 4px; }
  .sub { color: #666; margin: 0 0 16px; }
  table { width: 100%; border-collapse: collapse; }
  th, td { padding: 5px 4px; border-bottom: 1px solid #ddd; text-align: left; }
  th { background: #f1f5f1; }
  .num { text-align: right; }
  .footer { margin-top: 16px; color: #666; }
</style>
</head>
<body>
  <h1>JELBANK — Riwayat Setoran</h1>
  <p class="sub">{{ $nasabah->nama }} · {{ $nasabah->email }}</p>
  <table>
    <thead><tr><th>Tanggal</th><th>No. transaksi</th><th>Jenis</th><th class="num">Volume</th><th class="num">Saldo masuk</th><th>Status</th></tr></thead>
    <tbody>
      @foreach ($daftar as $data)
      <tr>
        <td>{{ tanggalIndo($data->tanggal) }}</td>
        <td>{{ $data->no_transaksi }}</td>
        <td>{{ $data->jenis?->nama_jenis ?? '-' }}</td>
        <td class="num">{{ formatLiter($data->volume) }} L</td>
        <td class="num">{{ rupiah($data->saldo_masuk) }}</td>
        <td>{{ $data->status }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <p class="footer">Saldo aktif: {{ rupiah($nasabah->saldo) }}</p>
</body>
</html>
