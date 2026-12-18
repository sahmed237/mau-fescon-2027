<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Participant Portal') — {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</title>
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
    .participant-sidebar {
      background: var(--brand-primary);
      color: rgba(255, 255, 255, 0.9);
      display: flex;
      flex-direction: column;
      padding: 22px 16px;
      border-right: 3px solid var(--brand-accent);
    }
    .participant-sidebar .admin-menu a.active {
      background: rgba(255, 255, 255, 0.16);
      border-left: 3px solid var(--brand-accent);
    }
    @media print {
      .participant-sidebar, .no-print { display: none !important; }
      .admin-shell { display: block !important; }
      .admin-content { padding: 0 !important; }
    }
  </style>
</head>
<body>
  <div class="admin-shell">
    <aside class="participant-sidebar">
      <div class="admin-brand">
        <strong>{{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</strong>
        <span>Participant Portal</span>
        <div style="margin-top:8px;font-size:0.82rem;color:#fff;font-weight:600;">{{ auth()->user()->name }}</div>
        <div style="font-size:0.75rem;color:rgba(255,255,255,0.68);">{{ auth()->user()->categoryInfo()['label'] }}</div>
      </div>

      <nav class="admin-menu" aria-label="Participant navigation">
        <a href="{{ route('participant.dashboard') }}" class="{{ request()->routeIs('participant.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('participant.abstracts.index') }}" class="{{ request()->routeIs('participant.abstracts.index') || request()->routeIs('participant.abstracts.edit') ? 'active' : '' }}">My Abstracts</a>
        <a href="{{ route('participant.abstracts.create') }}" class="{{ request()->routeIs('participant.abstracts.create') ? 'active' : '' }}">+ Submit Abstract</a>
        <a href="{{ route('participant.payments.index') }}" class="{{ request()->routeIs('participant.payments.*') ? 'active' : '' }}">Payments &amp; Receipts</a>
        <a href="{{ route('participant.profile.edit') }}" class="{{ request()->routeIs('participant.profile.*') ? 'active' : '' }}">My Profile</a>
      </nav>

      <div class="admin-sidebar-footer">
        <a href="{{ route('home') }}" style="color:rgba(255,255,255,0.85);">Conference Website</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-outline btn-sm" style="width:100%;margin-top:6px;">Sign Out</button>
        </form>
      </div>
    </aside>

    <main class="admin-content">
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
  </div>
</body>
</html>
