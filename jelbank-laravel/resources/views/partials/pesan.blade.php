{{-- Pesan sukses atau error dari controller (session flash) dan error validasi --}}
@if (session('sukses'))
  <div class="auth-alert auth-alert-success" data-flash="sukses">{{ session('sukses') }}</div>
@endif

@if (session('error'))
  <div class="auth-alert auth-alert-error" data-flash="error">{{ session('error') }}</div>
@endif

@if ($errors->any())
  <div class="auth-alert auth-alert-error" data-flash="error">
    @if ($errors->count() === 1)
      {{ $errors->first() }}
    @else
      <ul>
        @foreach ($errors->all() as $pesan)
          <li>{{ $pesan }}</li>
        @endforeach
      </ul>
    @endif
  </div>
@endif
