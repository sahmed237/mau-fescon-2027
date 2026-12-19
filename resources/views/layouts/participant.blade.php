<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Participant Portal') — {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</title>
  <script>
    (function () {
      const saved = localStorage.getItem('fescon_theme');
      const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      document.documentElement.setAttribute('data-theme', saved || (prefersDark ? 'dark' : 'light'));
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}" />
  <style>
    :root {
      --brand-primary: {{ $siteSettings['theme_primary'] ?? '#0a3125' }};
      --brand-primary-light: {{ $siteSettings['theme_primary_light'] ?? '#15803d' }};
      --brand-accent: {{ $siteSettings['theme_accent'] ?? '#e5a00d' }};
      --brand-navy: {{ $siteSettings['theme_navy'] ?? '#0b1324' }};
    }
    @media print {
      .ent-topbar, .no-print { display: none !important; }
      .ent-main { padding: 0 !important; max-width: 100% !important; }
    }
  </style>
</head>
<body>
  @php
    $initials = collect(explode(' ', trim(auth()->user()->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
  @endphp

  <!-- Enterprise Sticky Topbar (No Desktop Sidebar) -->
  <header class="ent-topbar no-print">
    <div class="ent-topbar-inner">
      <div style="display:flex;align-items:center;gap:12px;">
        <button type="button" class="icon-btn mobile-menu-btn" id="openMobileDrawer" aria-label="Open menu">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>

        <a href="{{ route('participant.dashboard') }}" class="ent-brand">
          <span class="ent-brand-icon" aria-hidden="true">F</span>
          <span class="ent-brand-text">
            <strong>{{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</strong>
            <span>Participant Portal</span>
          </span>
        </a>
      </div>

      <!-- Desktop Horizontal Navigation -->
      <nav class="ent-nav" aria-label="Participant navigation">
        <a href="{{ route('participant.dashboard') }}" class="{{ request()->routeIs('participant.dashboard') ? 'active' : '' }}">Overview</a>
        <a href="{{ route('participant.abstracts.index') }}" class="{{ request()->routeIs('participant.abstracts.index') || request()->routeIs('participant.abstracts.edit') ? 'active' : '' }}">My Abstracts</a>
        <a href="{{ route('participant.abstracts.create') }}" class="{{ request()->routeIs('participant.abstracts.create') ? 'active' : '' }}">Submit Abstract</a>
        <a href="{{ route('participant.payments.index') }}" class="{{ request()->routeIs('participant.payments.*') ? 'active' : '' }}">Payments</a>
        <a href="{{ route('participant.profile.edit') }}" class="{{ request()->routeIs('participant.profile.*') ? 'active' : '' }}">Profile</a>
      </nav>

      <!-- Right Actions: Light/Dark Theme Toggle + Profile Menu -->
      <div class="ent-actions">
        <button type="button" class="icon-btn" id="themeToggleBtn" aria-label="Toggle light and dark mode" title="Switch light / dark theme">
          <svg id="iconSun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
          <svg id="iconMoon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
        </button>

        <div class="user-menu">
          <button type="button" class="user-trigger" id="userMenuBtn" aria-expanded="false" aria-haspopup="true">
            <span class="user-avatar">{{ $initials ?: 'P' }}</span>
            <span class="user-name-label">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
          </button>

          <div class="user-dropdown" id="userDropdown" hidden>
            <div class="user-dropdown-header">
              <strong>{{ auth()->user()->name }}</strong>
              <span>{{ auth()->user()->categoryInfo()['label'] }}</span>
            </div>
            <a href="{{ route('participant.profile.edit') }}">My Profile &amp; Security</a>
            <a href="{{ route('home') }}">Conference Website</a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" style="color:#dc2626;">Sign Out</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Mobile-Only Slide-Over Drawer -->
  <div class="mobile-drawer-backdrop" id="mobileDrawerBackdrop" hidden></div>
  <aside class="mobile-drawer" id="mobileDrawer" hidden aria-label="Mobile navigation">
    <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;border-bottom:1px solid var(--border);">
      <strong style="font-family:var(--font-display);font-size:1.1rem;">{{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</strong>
      <button type="button" class="icon-btn" id="closeMobileDrawer" aria-label="Close menu">&times;</button>
    </div>

    <nav class="mobile-drawer-nav">
      <a href="{{ route('participant.dashboard') }}" class="{{ request()->routeIs('participant.dashboard') ? 'active' : '' }}">Overview</a>
      <a href="{{ route('participant.abstracts.index') }}" class="{{ request()->routeIs('participant.abstracts.index') || request()->routeIs('participant.abstracts.edit') ? 'active' : '' }}">My Abstracts</a>
      <a href="{{ route('participant.abstracts.create') }}" class="{{ request()->routeIs('participant.abstracts.create') ? 'active' : '' }}">+ Submit Abstract</a>
      <a href="{{ route('participant.payments.index') }}" class="{{ request()->routeIs('participant.payments.*') ? 'active' : '' }}">Payments &amp; Receipts</a>
      <a href="{{ route('participant.profile.edit') }}" class="{{ request()->routeIs('participant.profile.*') ? 'active' : '' }}">My Profile</a>
      <a href="{{ route('home') }}">Conference Website</a>
    </nav>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn btn-outline btn-sm" style="width:100%;">Sign Out</button>
    </form>
  </aside>

  <main class="ent-main">
    @if(session('success'))
      <div class="alert alert-success no-print">{{ session('success') }}</div>
    @endif
    @if(session('status'))
      <div class="alert alert-info no-print">{{ session('status') }}</div>
    @endif
    @if(session('warning'))
      <div class="alert alert-warning no-print">{{ session('warning') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error no-print">{{ session('error') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-error no-print">
        <strong>Please fix the following:</strong>
        <ul style="margin:6px 0 0 18px;padding:0;">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>

  <script>
    (function () {
      // Theme Toggle
      const toggleBtn = document.getElementById('themeToggleBtn');
      const iconSun = document.getElementById('iconSun');
      const iconMoon = document.getElementById('iconMoon');

      function syncThemeIcons() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if (iconSun && iconMoon) {
          iconSun.style.display = isDark ? 'block' : 'none';
          iconMoon.style.display = isDark ? 'none' : 'block';
        }
      }

      syncThemeIcons();
      if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
          const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
          document.documentElement.setAttribute('data-theme', next);
          localStorage.setItem('fescon_theme', next);
          syncThemeIcons();
        });
      }

      // User Dropdown
      const menuBtn = document.getElementById('userMenuBtn');
      const dropdown = document.getElementById('userDropdown');
      if (menuBtn && dropdown) {
        menuBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          const opening = dropdown.hidden;
          dropdown.hidden = !opening;
          menuBtn.setAttribute('aria-expanded', String(opening));
        });
        document.addEventListener('click', () => {
          dropdown.hidden = true;
          menuBtn.setAttribute('aria-expanded', 'false');
        });
      }

      // Mobile Drawer
      const openBtn = document.getElementById('openMobileDrawer');
      const closeBtn = document.getElementById('closeMobileDrawer');
      const drawer = document.getElementById('mobileDrawer');
      const backdrop = document.getElementById('mobileDrawerBackdrop');
      function setDrawer(open) {
        if (!drawer || !backdrop) return;
        drawer.hidden = !open;
        backdrop.hidden = !open;
        document.body.style.overflow = open ? 'hidden' : '';
      }
      if (openBtn) openBtn.addEventListener('click', () => setDrawer(true));
      if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
      if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));
    })();
  </script>
</body>
</html>
