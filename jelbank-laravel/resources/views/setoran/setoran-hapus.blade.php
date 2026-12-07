@extends('layouts.app')

@section('title', 'Hapus setoran')
@section('subjudul', 'Periksa data di bawah sebelum menghapus.')

@section('content')
<section class="panel form-panel">
  <h2>Ingin menghapus data ini?</h2>

  <dl class="detail-list">
    <div class="detail-row">
      <dt>No. transaksi</dt>
      <dd>{{ $setoran->no_transaksi }}</dd>
    </div>
    <div class="detail-row">
      <dt>Tanggal</dt>
      <dd>{{ $setoran->tanggal_indo }}</dd>
    </div>
    <div class="detail-row">
      <dt>Jenis</dt>
      <dd>{{ $setoran->nama_jenis }}</dd>
    </div>
    <div class="detail-row">
      <dt>Volume</dt>
      <dd>{{ $setoran->volume_teks }} liter</dd>
    </div>
    <div class="detail-row">
      <dt>Saldo masuk</dt>
      <dd>{{ $setoran->saldo_rupiah }}</dd>
    </div>
  </dl>

  <p class="field-hint">Saldo akunmu berkurang {{ $setoran->saldo_rupiah }} kalau setoran ini dihapus.</p>

  {{-- Penghapusan memakai method DELETE, jadi lewat form (bukan tautan biasa) --}}
  <form action="{{ url('/setoran/destroy/' . $setoran->id_setoran) }}" method="post" class="form-actions">
    @csrf
    @method('delete')
    <button type="submit" class="btn btn-danger">Ya, hapus</button>
    <a href="{{ url('/setoran') }}" class="btn btn-secondary">Batal</a>
  </form>
</section>
@endsection
