<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dashboard') — SITALANG</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/sitalang.css') }}">
<style>
  /* Skema warna grafik Realisasi vs Target:
     Target = biru, Realisasi = hijau tua */
  :root{
    --tgt-green: #0000CD;
    --real-yellow-bar: #1F8A54;
  }

  .bar-val{
    font-weight: 700 !important;
    font-size: 0.95rem !important;
    background: none !important;
    border: none !important;
    padding: 0 !important;
    box-shadow: none !important;
  }
  .bar-val.t-val, .t-val, span.t-val{
    color: #0000CD !important;
    background: none !important;
    opacity: 1 !important;
  }
  .bar-val.a-val, .a-val, span.a-val{
    color: #1F8A54 !important;
    background: none !important;
    opacity: 1 !important;
  }
  .bar-val.future-val{
    color: #9A9384 !important;
    background: none !important;
  }

  /* ===== Account dropdown (Ubah Password / Logout) ===== */
  .sidebar-foot{position:relative;}
  .account-menu{
    display:none;position:absolute;bottom:calc(100% + 10px);left:0;right:0;
    background:#f3efe4;border:1px solid #e4dfd0;border-radius:16px;
    box-shadow:0 20px 45px rgba(20,30,24,.28);overflow:hidden;z-index:20;
    padding-top:6px;
  }
  .account-menu.open{display:block;}
  .account-menu button, .account-menu a{
    display:flex;align-items:center;gap:12px;width:100%;padding:12px 18px;border:none;background:none;
    text-align:left;font-family:'Inter',sans-serif;font-size:14.5px;font-weight:600;color:#1e2a24;
    cursor:pointer;text-decoration:none;transition:background .15s ease;
  }
  .account-menu .menu-icon{
    width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;
  }
  .account-menu .menu-icon svg{width:15px;height:15px;}
  .account-menu .icon-password{background:rgba(201,150,46,.16);color:#b0812a;}
  .account-menu .icon-logout{background:rgba(161,61,48,.13);color:#a13d30;}
  .account-menu button:hover, .account-menu a:hover{background:#fff;}
  .account-menu .logout-item{color:#a13d30;border-top:1px solid #e4dfd0;margin-top:4px;padding-top:13px;}

  /* Modal Ubah Password */
  .pw-modal-overlay{
    display:none;position:fixed;inset:0;background:rgba(20,30,24,.55);z-index:1000;
    align-items:flex-start;justify-content:center;padding:48px 20px;overflow-y:auto;
  }
  .pw-modal-overlay.open{display:flex;}
  .pw-modal{background:#fff;border-radius:16px;max-width:420px;width:100%;padding:28px;
    box-shadow:0 20px 60px rgba(0,0,0,.25);position:relative;}
  .pw-modal h3{font-family:'Space Grotesk',sans-serif;margin:0 0 4px;font-size:20px;}
  .pw-modal .sub{color:#5c6b62;font-size:13px;margin:0 0 18px;}
  .pw-modal .field{margin-bottom:14px;}
  .pw-modal .field label{display:block;font-size:13px;font-weight:600;margin-bottom:5px;}
  .pw-modal .field input[type=password]{
    width:100%;border:1px solid #e4dfd0;border-radius:8px;padding:9px 12px;font-size:14px;
    background:#f3efe4;box-sizing:border-box;
  }
  .pw-modal-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:20px;}
  .pw-btn-cancel{background:none;border:1px solid #e4dfd0;border-radius:8px;padding:10px 18px;cursor:pointer;font-size:14px;}
  .pw-btn-save{background:#c9962e;color:#fff;border:none;border-radius:8px;padding:10px 20px;font-weight:600;cursor:pointer;font-size:14px;}
  .pw-btn-save:hover{background:#b0812a;}
  .pw-close-x{position:absolute;top:14px;right:16px;border:none;background:none;font-size:18px;cursor:pointer;color:#8a8f86;}
</style>
@stack('styles')
</head>
<body>
<section class="view active">
  <div class="shell">
    <aside class="sidebar">
      <div class="brand-mark"><div class="stake"></div><span>SITALANG</span></div>

      <div class="nav-group">
        <p class="nav-label">Monitoring</p>

        @if(auth()->user()->isKph())
          <a href="{{ route('kph.ringkasan') }}" class="nav-item {{ request()->routeIs('kph.ringkasan') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
          </a>
        @elseif(auth()->user()->isAsper())
          <a href="{{ route('asper.dashboard') }}" class="nav-item {{ request()->routeIs('asper.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
          </a>
          <a href="{{ route('asper.progres') }}" class="nav-item {{ request()->routeIs('asper.progres') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4v16h16M8 15l3-4 3 3 4-6"/></svg>
            Progres realisasi
          </a>
        @endif
      </div>

      @if(auth()->user()->isKph())
        <div class="nav-group">
          <p class="nav-label">Perencanaan</p>
          <a href="{{ route('kph.target') }}" class="nav-item {{ request()->routeIs('kph.target') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2v4M12 18v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M2 12h4M18 12h4M4.9 19.1l2.8-2.8M16.3 7.7l2.8-2.8"/></svg>
            Target progres
          </a>
        </div>
      @endif

      <div class="sidebar-foot">
        <!-- Dropdown akun: Ubah Password & Logout -->
        <div class="account-menu" id="accountMenu">
          <button type="button" onclick="openChangePassword()">
            <span class="menu-icon icon-password">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            </span>
            Ubah Password
          </button>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-item">
              <span class="menu-icon icon-logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
              </span>
              Logout
            </button>
          </form>
        </div>

        <div class="user-chip" style="cursor:pointer;" onclick="toggleAccountMenu()">
          <div class="av">{{ strtoupper(substr(auth()->user()->nama ?? '??', 0, 2)) }}</div>
          <div class="info">
            <p>{{ auth()->user()->nama ?? '-' }}</p>
            <span>
              @if(auth()->user()->isKph()) KPH
              @elseif(auth()->user()->isAsper()) ASPER (BKPH {{ auth()->user()->bkph->nama_bkph ?? '-' }})
              @else {{ auth()->user()->role }}
              @endif
              · klik untuk opsi
            </span>
          </div>
        </div>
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

<!-- Modal: Ubah Password (akun sendiri) -->
<div class="pw-modal-overlay" id="modal-password">
  <div class="pw-modal">
    <button type="button" class="pw-close-x" onclick="closeModal('modal-password')">✕</button>
    <h3>Ubah Password</h3>
    <p class="sub">Perbarui password akun Anda sendiri.</p>
    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      @method('PUT')
      <div class="field">
        <label for="p_current">Password saat ini</label>
        <input type="password" id="p_current" name="current_password">
      </div>
      <div class="field">
        <label for="p_new">Password baru</label>
        <input type="password" id="p_new" name="password">
      </div>
      <div class="field">
        <label for="p_confirm">Konfirmasi password baru</label>
        <input type="password" id="p_confirm" name="password_confirmation">
      </div>
      <div class="pw-modal-actions">
        <button type="button" class="pw-btn-cancel" onclick="closeModal('modal-password')">Batal</button>
        <button type="submit" class="pw-btn-save">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
  function toggleAccountMenu(forceState){
    const menu = document.getElementById('accountMenu');
    if (typeof forceState === 'boolean') {
      menu.classList.toggle('open', forceState);
    } else {
      menu.classList.toggle('open');
    }
  }

  function openChangePassword(){
    toggleAccountMenu(false);
    document.getElementById('modal-password').classList.add('open');
  }

  function closeModal(id){ document.getElementById(id).classList.remove('open'); }

  // Tutup dropdown akun saat klik di luar area sidebar-foot
  document.addEventListener('click', function(e){
    const footer = document.querySelector('.sidebar-foot');
    if (footer && !footer.contains(e.target)) {
      document.getElementById('accountMenu').classList.remove('open');
    }
  });

  // Tutup modal saat klik overlay
  document.querySelectorAll('.pw-modal-overlay').forEach(function(overlay){
    overlay.addEventListener('click', function(e){
      if (e.target === overlay) overlay.classList.remove('open');
    });
  });

  // Tutup dengan Escape
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape'){
      document.querySelectorAll('.pw-modal-overlay.open').forEach(o => o.classList.remove('open'));
      document.getElementById('accountMenu').classList.remove('open');
    }
  });

  // Jika validasi ubah password gagal, buka lagi modalnya otomatis
  @if ($errors->has('current_password') || ($errors->any() && old('current_password') !== null))
    document.addEventListener('DOMContentLoaded', function(){
      document.getElementById('modal-password').classList.add('open');
    });
  @endif
</script>
@stack('scripts')
</body>
</html>