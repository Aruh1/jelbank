<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') - JELBANK</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style/style.css') }}">
</head>
<body>

  <div class="dash">
    @include('partials.sidebar')

    <main class="dash-main">
      <header class="dash-top">
        <div>
          <h1>@yield('heading', $__env->yieldContent('title'))</h1>
          <p>@yield('subjudul')</p>
        </div>
        <div class="user-chip">
          <span class="avatar" aria-hidden="true">{{ Auth::user()->inisial }}</span>
          <span>{{ Auth::user()->nama }}</span>
        </div>
      </header>

      @include('partials.pesan')

      @yield('content')
    </main>
  </div>

  <div class="toast-container" id="toastContainer" aria-live="polite"></div>

  <script src="{{ asset('js/dashboard.js') }}" defer></script>
</body>
</html>
