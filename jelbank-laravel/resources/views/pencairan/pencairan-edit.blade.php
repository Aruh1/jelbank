@extends('layouts.app')

@section('title', 'Ubah metode pencairan')
@section('subjudul', 'Perbarui data rekening bank atau e-wallet.')

@section('content')
<section class="panel form-panel">
  <form action="{{ url('/pencairan/update/' . $pencairan->id_pencairan) }}" method="post">
    @csrf
    @method('put')

    <div class="field">
      <label for="metode">Metode</label>
      <select id="metode" name="metode" required>
        <option value="">Pilih metode</option>
        @foreach ($daftarMetode as $grup => $daftar)
          <optgroup label="{{ $grup }}">
            @foreach ($daftar as $metode)
              <option value="{{ $metode }}" @selected(old('metode', $pencairan->metode) === $metode)>{{ $metode }}</option>
            @endforeach
          </optgroup>
        @endforeach
      </select>
    </div>
    <div class="field">
      <label for="nomor">Nomor rekening / HP</label>
      <input type="text" id="nomor" name="nomor" maxlength="30" value="{{ old('nomor', $pencairan->nomor) }}" required>
    </div>
    <div class="field">
      <label for="status">Status</label>
      <select id="status" name="status">
        <option value="Aktif" @selected(old('status', $pencairan->status) === 'Aktif')>Aktif</option>
        <option value="Utama" @selected(old('status', $pencairan->status) === 'Utama')>Utama</option>
      </select>
      <span class="field-hint">Hanya satu metode yang bisa menjadi Utama.</span>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
      <a href="{{ url('/pencairan') }}" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</section>
@endsection
