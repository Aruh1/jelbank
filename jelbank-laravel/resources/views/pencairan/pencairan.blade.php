@extends('layouts.app')

@section('title', 'Metode pencairan')
@section('subjudul', 'Kelola rekening bank dan e-wallet untuk mencairkan saldo.')

@section('content')
<section class="panel">
  <div class="panel-head">
    <h2>Daftar metode</h2>
    <div class="panel-actions">
      @if ($daftar->isNotEmpty())
        <a href="{{ url('/pencairan/cetak') }}" target="_blank" rel="noopener" class="btn btn-secondary">Cetak PDF</a>
      @endif
      <a href="{{ url('/pencairan/tambah') }}" class="btn btn-primary">Tambah metode</a>
    </div>
  </div>
  <div class="table-wrap">
    <table class="table-stack">
      <thead>
        <tr>
          <th>Metode</th>
          <th>Nomor</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($daftar as $data)
        <tr>
          <td data-label="Metode">{{ $data->metode }}</td>
          <td data-label="Nomor">{{ $data->nomor_samar }}</td>
          <td data-label="Status"><span class="status">{{ $data->status }}</span></td>
          <td class="action-links">
            <a class="edit" href="{{ url('/pencairan/edit/' . $data->id_pencairan) }}">Ubah</a>
            <a class="delete" href="{{ url('/pencairan/hapus/' . $data->id_pencairan) }}"
               data-proses="{{ url('/pencairan/destroy/' . $data->id_pencairan) }}">Hapus</a>
          </td>
        </tr>
        @empty
        <tr class="empty-row">
          <td colspan="4">Belum ada metode pencairan. Klik Tambah metode untuk mulai.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
