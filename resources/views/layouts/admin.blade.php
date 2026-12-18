<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Manajemen User') — SITALANG</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/sitalang.css') }}">
@stack('styles')
</head>
<body>
<section class="view active">
  <div class="shell">
    <aside class="sidebar">
      <div class="brand-mark"><div class="stake"></div><span>SITALANG</span></div>
      <div class="nav-group">
        <p class="nav-label">Administrasi</p>
        <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Manajemen user
        </a>
      </div>
      <div class="sidebar-foot">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <div class="user-chip" style="cursor:pointer;" onclick="this.closest('form').submit()">
            <div class="av">{{ strtoupper(substr(auth()->user()->nama ?? 'AD', 0, 2)) }}</div>
            <div class="info"><p>{{ auth()->user()->nama ?? 'Admin' }}</p><span>Administrator · klik untuk keluar</span></div>
          </div>
        </form>
      </div>
    </aside>

    <main class="main">
      @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
      @endif
      @yield('content')
    </main>
  </div>
</section>
@stack('scripts')
</body>
</html>