<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - JELBANK</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style/style.css') }}">
</head>
<body>

  <main class="auth">
    <aside class="auth-brand">
      <a href="{{ url('/login') }}" class="logo">JELBANK</a>
      <div class="auth-brand-text">
        <p class="auth-tagline">Pantau saldo jelantahmu dari satu akun.</p>
        <p>Masuk untuk mengelola metode pencairan saldo.</p>
      </div>
      <div class="auth-rate">
        <span>Nilai tukar hari ini</span>
        <strong>Rp 3.000 per liter</strong>
      </div>
    </aside>

    <div class="auth-panel">
      <div class="auth-card">
        <h1>Masuk</h1>
        <p class="auth-sub">Gunakan email dan kata sandi akunmu.</p>

        @if ($errors->any())
          <div class="auth-alert auth-alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ url('/login') }}" method="post">
          @csrf
          <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="nama@email.com" autocomplete="email" value="{{ old('email') }}" required>
          </div>
          <div class="field">
            <label for="password">Kata sandi</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
      </div>
    </div>
  </main>

</body>
</html>
