{{-- Pilihan <option> jenis minyak untuk <select>. $terpilih = id_jenis yang sedang dipilih. --}}
@foreach ($daftarJenis as $jenis)
  <option value="{{ $jenis->id_jenis }}" @selected((int) old('jenis', $terpilih ?? 0) === $jenis->id_jenis)>
    {{ $jenis->nama_jenis }} ({{ $jenis->harga_rupiah }} per liter)
  </option>
@endforeach
