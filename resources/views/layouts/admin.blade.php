<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Admin') — {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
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
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div class="admin-brand">
        <strong>{{ $siteSettings['site_name'] ?? 'FESCON 2027' }} Admin</strong>
        <span>{{ auth()->user()->name }} ({{ auth()->user()->role?->name }})</span>
      </div>

      <nav class="admin-menu">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Overview</a>

        @if(auth()->user()->hasPermission('review_abstracts'))
          <a href="{{ route('admin.abstracts.index') }}" class="{{ request()->routeIs('admin.abstracts.*') ? 'active' : '' }}">Abstract Reviews</a>
        @endif

        @if(auth()->user()->hasPermission('manage_payments'))
          <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">Payments</a>
        @endif

        @if(auth()->user()->hasPermission('manage_users'))
          <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
        @endif

        @if(auth()->user()->hasPermission('manage_roles'))
          <a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">Roles &amp; Permissions</a>
        @endif

        @if(auth()->user()->hasPermission('manage_settings'))
          <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">Settings (Theme, SMTP, Gateways)</a>
        @endif

        @if(auth()->user()->hasPermission('manage_email_templates'))
          <a href="{{ route('admin.email-templates.index') }}" class="{{ request()->routeIs('admin.email-templates.*') ? 'active' : '' }}">Email Templates</a>
        @endif
      </nav>

      <div class="admin-sidebar-footer">
        <a href="{{ route('home') }}" style="color:#cbd5e1;">View Public Website</a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="btn btn-outline btn-sm" style="width:100%;margin-top:6px;">Sign Out</button>
        </form>
      </div>
    </aside>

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
</body>
</html>
