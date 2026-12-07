@extends('layouts.app')
@use('App\Support\Format')

@section('title', 'Dashboard')
@section('heading', 'Halo, ' . $nasabah->nama)
@section('subjudul', 'Ringkasan setoran minyak jelantahmu.')

@section('content')
<div class="summary" id="ringkasan">
  <div class="balance">
    <div>
      <p class="balance-label">Saldo aktif</p>
      <p class="balance-amount">{{ Format::rupiah($nasabah->saldo) }}</p>
    </div>
    <a href="#setor" class="btn btn-primary">Setor minyak</a>
  </div>
  <div class="panel">
    <p class="stat-label">Total setoran</p>
    <p class="stat-value">{{ Format::liter($totalLiter) }} liter</p>
  </div>
  <div class="panel">
    <p class="stat-label">Jumlah transaksi</p>
    <p class="stat-value">{{ $jumlahSetoran }} kali</p>
  </div>
</div>

{{-- Widget: jumlah data pada tabel --}}
<section class="widgets" id="widget" aria-label="Jumlah data">
  <a href="{{ url('/setoran') }}" class="widget widget-setoran">
    <span class="widget-label">Data setoran</span>
    <span class="widget-value">{{ $jumlahSetoran }}</span>
    <span class="widget-note">Setoran milikmu. Kelola</span>
  </a>
  <a href="{{ url('/pencairan') }}" class="widget widget-pencairan">
    <span class="widget-label">Metode pencairan</span>
    <span class="widget-value">{{ $jumlahPencairan }}</span>
    <span class="widget-note">Metode milikmu. Kelola</span>
  </a>
  <div class="widget widget-jenis">
    <span class="widget-label">Jenis minyak</span>
    <span class="widget-value">{{ $jumlahJenis }}</span>
    <span class="widget-note">Tersedia untuk disetor</span>
  </div>
  <div class="widget widget-nasabah">
    <span class="widget-label">Nasabah</span>
    <span class="widget-value">{{ $jumlahNasabah }}</span>
    <span class="widget-note">Terdaftar di JELBANK</span>
  </div>
</section>

<div class="dash-grid">
  <section class="panel" id="setor">
    <h2>Setor minyak jelantah</h2>
    {{-- CREATE setoran: dikirim ke SetoranController@store --}}
    <form action="{{ url('/setoran/store') }}" method="post">
      @csrf
      <input type="hidden" name="dari" value="dashboard">
      <div class="field">
        <label for="jenis">Jenis minyak</label>
        <select id="jenis" name="jenis" required>
          @include('partials.opsi-jenis', ['daftarJenis' => $jenisMinyak])
        </select>
      </div>
      <div class="field">
        <label for="volume">Volume (liter)</label>
        <input type="number" id="volume" name="volume" min="0.5" max="100" step="0.5" placeholder="Contoh: 2" value="{{ old('volume') }}" required>
        <span class="field-hint">Saldo dihitung otomatis dari volume dan harga per liter.</span>
      </div>
      <button type="submit" class="btn btn-primary">Setor sekarang</button>
    </form>
  </section>

  <section class="panel" id="struk">
    <h2>Struk terakhir</h2>
    @if ($struk)
      <div class="receipt">
        <div class="receipt-header">
          <span>Struk Setoran</span>
          <span class="receipt-status">{{ $struk->status }}</span>
        </div>
        <dl class="receipt-body">
          <div class="receipt-row">
            <dt>Tanggal</dt>
            <dd>{{ $struk->tanggal_indo }}</dd>
          </div>
          <div class="receipt-row">
            <dt>Jenis</dt>
            <dd>{{ $struk->nama_jenis }}</dd>
          </div>
          <div class="receipt-row">
            <dt>Volume</dt>
            <dd>{{ $struk->volume_teks }} Liter</dd>
          </div>
          <div class="receipt-row">
            <dt>Harga / Liter</dt>
            <dd>{{ $struk->harga_liter_rupiah }}</dd>
          </div>
        </dl>
        <div class="receipt-total">
          <span>Saldo masuk</span>
          <span class="receipt-amount">{{ $struk->saldo_rupiah }}</span>
        </div>
        <div class="receipt-footer">No. Transaksi {{ $struk->no_transaksi }}</div>
      </div>
      <div class="panel-action">
        <a href="{{ url('/setoran/struk/' . $struk->id_setoran) }}" target="_blank" rel="noopener" class="btn btn-secondary">Unduh struk</a>
      </div>
    @else
      <p class="empty-text">Belum ada struk. Setoran pertamamu akan muncul di sini.</p>
    @endif
  </section>
</div>

<section class="panel" id="riwayat">
  <div class="panel-head">
    <h2>Riwayat setoran</h2>
    <div class="panel-actions">
      @if ($riwayat->isNotEmpty())
        <a href="{{ url('/setoran/cetak') }}" target="_blank" rel="noopener" class="btn btn-secondary">Cetak PDF</a>
      @endif
      <a href="{{ url('/setoran') }}" class="btn btn-secondary">Kelola setoran</a>
    </div>
  </div>
  <div class="table-wrap">
    <table class="table-stack">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>No. transaksi</th>
          <th>Jenis</th>
          <th class="num">Volume</th>
          <th class="num">Saldo masuk</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($riwayat as $baris)
          <tr>
            <td data-label="Tanggal">{{ $baris->tanggal_indo }}</td>
            <td data-label="No. transaksi">{{ $baris->no_transaksi }}</td>
            <td data-label="Jenis">{{ $baris->nama_jenis }}</td>
            <td class="num" data-label="Volume">{{ $baris->volume_teks }} L</td>
            <td class="num" data-label="Saldo masuk">{{ $baris->saldo_rupiah }}</td>
            <td data-label="Status"><span class="status">{{ $baris->status }}</span></td>
          </tr>
        @empty
          <tr class="empty-row"><td colspan="6">Belum ada setoran.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($jumlahSetoran > $riwayat->count())
    <p class="table-total">Menampilkan {{ $riwayat->count() }} setoran terbaru dari {{ $jumlahSetoran }}. <a href="{{ url('/setoran') }}">Lihat semua</a></p>
  @endif
</section>

<section class="panel" id="pencairan">
  <div class="panel-head">
    <h2>Metode pencairan saldo</h2>
    <a href="{{ url('/pencairan') }}" class="btn btn-secondary">Kelola metode</a>
  </div>
  <div class="table-wrap">
    <table class="table-stack">
      <thead>
        <tr>
          <th>Metode</th>
          <th>Nomor</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($daftarMetode as $metode)
          <tr>
            <td data-label="Metode">{{ $metode->metode }}</td>
            <td data-label="Nomor">{{ $metode->nomor_samar }}</td>
            <td data-label="Status"><span class="status">{{ $metode->status }}</span></td>
          </tr>
        @empty
          <tr class="empty-row"><td colspan="3">Belum ada metode pencairan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
