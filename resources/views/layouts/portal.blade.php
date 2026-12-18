<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Portal') — {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</title>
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
  <header class="portal-header">
    <div class="portal-header-inner">
      <a href="{{ route('home') }}" class="portal-brand">
        <strong>{{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</strong>
        <span>MAU, Yola &middot; Faculty of Environmental Sciences</span>
      </a>

      <nav class="portal-nav">
        <a href="{{ route('home') }}">Conference Site</a>
        @auth
          @if(auth()->user()->canAccessAdmin())
            <a href="{{ route('admin.dashboard') }}" style="background:rgba(229,160,13,0.22);color:#fef08a;">Admin Panel</a>
          @else
            <a href="{{ route('participant.dashboard') }}">Participant Portal</a>
          @endif
          <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">Sign Out</button>
          </form>
        @else
          <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Sign In</a>
          <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}" style="background:var(--brand-accent);color:var(--brand-navy);">Sign Up</a>
        @endauth
      </nav>
    </div>
  </header>

  <main class="@yield('main_class', 'portal-main')">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('status'))
      <div class="alert alert-info">{{ session('status') }}</div>
    @endif
    @if(session('warning'))
      <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-error">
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
</body>
</html>
