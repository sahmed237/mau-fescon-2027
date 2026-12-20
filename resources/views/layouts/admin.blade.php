<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Admin') — {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</title>
  <script>
    (function () {
      const savedTheme = localStorage.getItem('fescon_theme');
      const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      document.documentElement.setAttribute('data-theme', savedTheme || (prefersDark ? 'dark' : 'light'));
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
  </style>
</head>
<body>
  @php
    $adminInitials = collect(explode(' ', trim(auth()->user()->name)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => strtoupper(mb_substr($p, 0, 1)))
        ->implode('');
  @endphp

  <div class="admin-shell" id="adminShell">
    <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>

    <aside class="admin-sidebar" aria-label="Admin navigation">
      <div class="admin-brand">
        <span class="admin-brand-mark">F</span>
        <div class="admin-brand-text">
          <strong>{{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</strong>
          <span>Admin Console</span>
        </div>
      </div>

      <nav class="admin-menu">
        <div class="admin-nav-section">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Overview">
          <i data-lucide="layout-dashboard"></i>
          <span>Overview</span>
        </a>

        @if(auth()->user()->hasPermission('review_abstracts'))
          <a href="{{ route('admin.abstracts.index') }}" class="{{ request()->routeIs('admin.abstracts.*') ? 'active' : '' }}" title="Abstract Reviews">
            <i data-lucide="file-text"></i>
            <span>Abstract Reviews</span>
          </a>
        @endif

        @if(auth()->user()->hasPermission('manage_payments'))
          <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" title="Payments">
            <i data-lucide="credit-card"></i>
            <span>Payments</span>
          </a>
        @endif

        @if(auth()->user()->hasPermission('manage_users') || auth()->user()->hasPermission('manage_roles'))
          <div class="admin-nav-section">People &amp; Access</div>
        @endif

        @if(auth()->user()->hasPermission('manage_users'))
          <a href="{{ route('admin.participants.index') }}" class="{{ request()->routeIs('admin.participants.*') ? 'active' : '' }}" title="Participants">
            <i data-lucide="graduation-cap"></i>
            <span>Participants</span>
          </a>
          <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" title="Admin Users">
            <i data-lucide="user-cog"></i>
            <span>Admin Users</span>
          </a>
        @endif

        @if(auth()->user()->hasPermission('manage_roles'))
          <a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" title="Roles & Permissions">
            <i data-lucide="shield-check"></i>
            <span>Roles &amp; Permissions</span>
          </a>
        @endif

        @if(auth()->user()->hasPermission('manage_settings') || auth()->user()->hasPermission('manage_email_templates'))
          <div class="admin-nav-section">Configuration</div>
        @endif

        @if(auth()->user()->hasPermission('manage_settings'))
          <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" title="Categories & Fees">
            <i data-lucide="tags"></i>
            <span>Categories &amp; Fees</span>
          </a>
          <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" title="Settings">
            <i data-lucide="settings"></i>
            <span>Settings</span>
          </a>
        @endif

        @if(auth()->user()->hasPermission('manage_email_templates'))
          <a href="{{ route('admin.email-templates.index') }}" class="{{ request()->routeIs('admin.email-templates.*') ? 'active' : '' }}" title="Email Templates">
            <i data-lucide="mail"></i>
            <span>Email Templates</span>
          </a>
        @endif
      </nav>

      <div class="admin-sidebar-footer">
        <a href="{{ route('home') }}" title="View Public Website">
          <i data-lucide="globe"></i>
          <span>Public Website</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" title="Sign Out" style="color:#fca5a5;">
            <i data-lucide="log-out"></i>
            <span>Sign Out</span>
          </button>
        </form>
      </div>
    </aside>

    <div class="admin-main-col">
      <!-- Sticky Enterprise Admin Topbar -->
      <header class="admin-topbar">
        <div class="admin-topbar-left">
          <button type="button" class="icon-btn" id="sidebarToggleBtn" aria-label="Toggle sidebar" title="Hide / Show Sidebar">
            <i data-lucide="panel-left"></i>
          </button>
          <span class="admin-topbar-title">@yield('title', 'Overview')</span>
        </div>

        <div class="admin-topbar-right">
          <button type="button" class="icon-btn" id="adminThemeToggle" aria-label="Toggle theme" title="Switch Light / Dark Mode">
            <i data-lucide="sun" id="adminSun" style="display:none;"></i>
            <i data-lucide="moon" id="adminMoon"></i>
          </button>

          <div class="admin-user-pill">
            <span class="user-avatar" style="width:28px;height:28px;font-size:0.74rem;">{{ $adminInitials ?: 'A' }}</span>
            <div style="line-height:1.15;">
              <strong>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 20) }}</strong>
              <span style="display:block;">{{ auth()->user()->role?->name ?? 'Admin' }}</span>
            </div>
          </div>
        </div>
      </header>

      <main class="admin-content">
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('status'))
          <div class="alert alert-info">{{ session('status') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
          <div class="alert alert-error">
            <strong>Validation error:</strong>
            <ul style="margin:6px 0 0 18px;padding:0;">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    (function () {
      if (window.lucide) {
        lucide.createIcons();
      }

      const shell = document.getElementById('adminShell');
      const toggleBtn = document.getElementById('sidebarToggleBtn');
      const backdrop = document.getElementById('adminSidebarBackdrop');

      // Restore desktop collapsed preference
      if (window.innerWidth > 960 && localStorage.getItem('fescon_admin_sidebar') === 'collapsed') {
        shell.classList.add('sidebar-collapsed');
      }

      if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
          if (window.innerWidth <= 960) {
            shell.classList.toggle('mobile-sidebar-open');
          } else {
            const collapsed = shell.classList.toggle('sidebar-collapsed');
            localStorage.setItem('fescon_admin_sidebar', collapsed ? 'collapsed' : 'expanded');
          }
        });
      }

      if (backdrop) {
        backdrop.addEventListener('click', () => {
          shell.classList.remove('mobile-sidebar-open');
        });
      }

      // Light / Dark Mode Toggle
      const themeBtn = document.getElementById('adminThemeToggle');
      function syncThemeIcons() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const sun = document.getElementById('adminSun');
        const moon = document.getElementById('adminMoon');
        if (sun && moon) {
          sun.style.display = isDark ? 'block' : 'none';
          moon.style.display = isDark ? 'none' : 'block';
        }
      }
      syncThemeIcons();
      if (themeBtn) {
        themeBtn.addEventListener('click', () => {
          const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
          document.documentElement.setAttribute('data-theme', next);
          localStorage.setItem('fescon_theme', next);
          syncThemeIcons();
        });
      }
    })();
  </script>
</body>
</html>
