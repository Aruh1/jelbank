@extends('layouts.app')

@section('title', 'Hapus metode pencairan')
@section('subjudul', 'Periksa data di bawah sebelum menghapus.')

@section('content')
<section class="panel form-panel">
  <h2>Ingin menghapus data ini?</h2>

  <dl class="detail-list">
    <div class="detail-row">
      <dt>Metode</dt>
      <dd>{{ $pencairan->metode }}</dd>
    </div>
    <div class="detail-row">
      <dt>Nomor</dt>
      <dd>{{ $pencairan->nomor_samar }}</dd>
    </div>
    <div class="detail-row">
      <dt>Status</dt>
      <dd>{{ $pencairan->status }}</dd>
    </div>
  </dl>

  {{-- Penghapusan memakai method DELETE, jadi lewat form (bukan tautan biasa) --}}
  <form action="{{ url('/pencairan/destroy/' . $pencairan->id_pencairan) }}" method="post" class="form-actions">
    @csrf
    @method('delete')
    <button type="submit" class="btn btn-danger">Ya, hapus</button>
    <a href="{{ url('/pencairan') }}" class="btn btn-secondary">Batal</a>
  </form>
</section>
@endsection
