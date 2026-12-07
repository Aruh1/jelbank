@extends('layouts.app')

@section('title', 'Ubah setoran')
@section('subjudul', 'Perbarui jenis minyak dan volume setoran.')

@section('content')
<section class="panel form-panel">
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
      <dt>Saldo masuk saat ini</dt>
      <dd>{{ $setoran->saldo_rupiah }}</dd>
    </div>
  </dl>

  <form action="{{ url('/setoran/update/' . $setoran->id_setoran) }}" method="post">
    @csrf
    @method('put')

    <div class="field">
      <label for="jenis">Jenis minyak</label>
      <select id="jenis" name="jenis" required>
        @include('partials.opsi-jenis', ['terpilih' => $setoran->id_jenis])
      </select>
    </div>
    <div class="field">
      <label for="volume">Volume (liter)</label>
      <input type="number" id="volume" name="volume" min="0.5" max="100" step="0.5" value="{{ old('volume', $setoran->volume_input) }}" required>
      <span class="field-hint">Saldo masuk dihitung ulang dengan harga per liter saat ini, lalu saldo akunmu ikut disesuaikan.</span>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
      <a href="{{ url('/setoran') }}" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</section>
@endsection
