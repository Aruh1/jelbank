@extends('layouts.app')
@use('App\Support\Format')

@section('title', 'Riwayat setoran')
@section('subjudul', 'Kelola setoran minyak jelantah yang sudah kamu simpan.')

@section('content')
<section class="panel">
  <div class="panel-head">
    <h2>Daftar setoran</h2>
    <div class="panel-actions">
      @if ($daftar->isNotEmpty())
        <a href="{{ url('/setoran/cetak') }}" target="_blank" rel="noopener" class="btn btn-secondary">Cetak PDF</a>
      @endif
      <a href="{{ url('/setoran/tambah') }}" class="btn btn-primary">Tambah setoran</a>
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
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($daftar as $data)
          <tr>
            <td data-label="Tanggal">{{ $data->tanggal_indo }}</td>
            <td data-label="No. transaksi">{{ $data->no_transaksi }}</td>
            <td data-label="Jenis">{{ $data->nama_jenis }}</td>
            <td class="num" data-label="Volume">{{ $data->volume_teks }} L</td>
            <td class="num" data-label="Saldo masuk">{{ $data->saldo_rupiah }}</td>
            <td data-label="Status"><span class="status">{{ $data->status }}</span></td>
            <td class="action-links">
              <button type="button" class="btn-detail"
                      data-tanggal="{{ $data->tanggal_indo }}"
                      data-no="{{ $data->no_transaksi }}"
                      data-jenis="{{ $data->nama_jenis }}"
                      data-volume="{{ $data->volume_teks }} liter"
                      data-harga="{{ $data->harga_liter_rupiah }}"
                      data-saldo="{{ $data->saldo_rupiah }}"
                      data-status="{{ $data->status }}">Detail</button>
              <a class="edit" href="{{ url('/setoran/edit/' . $data->id_setoran) }}">Ubah</a>
              <a class="delete" href="{{ url('/setoran/hapus/' . $data->id_setoran) }}"
                 data-proses="{{ url('/setoran/destroy/' . $data->id_setoran) }}"
                 data-label="setoran {{ $data->no_transaksi }}">Hapus</a>
            </td>
          </tr>
        @empty
          <tr class="empty-row"><td colspan="7">Belum ada setoran. Klik Tambah setoran untuk mulai.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($daftar->isNotEmpty())
    <p class="table-total">
      Total {{ $daftar->count() }} setoran: <strong>{{ Format::liter($totalVolume) }} liter</strong>
      dan <strong>{{ Format::rupiah($totalSaldo) }}</strong>
    </p>
  @endif
</section>
@endsection
