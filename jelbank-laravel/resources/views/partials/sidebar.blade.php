<aside class="sidebar">
  <a href="{{ url('/pencairan') }}" class="logo">JELBANK</a>
  <nav class="side-nav" aria-label="Menu dashboard">
    <a href="{{ url('/pencairan') }}" class="{{ request()->is('pencairan*') ? 'active' : '' }}">Metode pencairan</a>
  </nav>

  {{-- Keluar memakai form POST (dengan @csrf) karena logout mengubah data session --}}
  <form action="{{ url('/logout') }}" method="post" class="side-logout-form">
    @csrf
    <button type="submit" class="side-logout">Keluar</button>
  </form>
</aside>
