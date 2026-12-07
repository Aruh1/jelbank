@extends('layouts.app')

@section('title', 'Tambah setoran')
@section('subjudul', 'Catat setoran minyak jelantah baru. Saldo masuk dihitung otomatis.')

@section('content')
<section class="panel form-panel">
  <form action="{{ url('/setoran/store') }}" method="post">
    @csrf

    <div class="field">
      <label for="jenis">Jenis minyak</label>
      <select id="jenis" name="jenis" required>
        @include('partials.opsi-jenis')
      </select>
    </div>
    <div class="field">
      <label for="volume">Volume (liter)</label>
      <input type="number" id="volume" name="volume" min="0.5" max="100" step="0.5" placeholder="Contoh: 2" value="{{ old('volume') }}" required>
      <span class="field-hint">Saldo masuk dihitung dari volume dikali harga per liter.</span>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ url('/setoran') }}" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</section>
@endsection
