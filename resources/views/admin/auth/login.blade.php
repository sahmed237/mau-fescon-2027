<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Sign In — {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</title>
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
    body {
      min-height: 100vh;
      display: grid;
      place-items: center;
      background: linear-gradient(145deg, var(--brand-navy) 0%, var(--brand-primary) 100%);
      padding: 20px;
    }
    .admin-login-card {
      width: min(440px, 100%);
      background: #ffffff;
      border-radius: 16px;
      padding: 34px 32px;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
      border-top: 4px solid var(--brand-accent);
    }
    .admin-pill {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      padding: 4px 10px;
      border-radius: 999px;
      background: #0b1324;
      color: var(--brand-accent);
      margin-bottom: 12px;
    }
    .admin-login-card h1 {
      font-family: var(--font-display);
      font-size: 1.65rem;
      color: var(--brand-navy);
      margin-bottom: 6px;
    }
  </style>
</head>
<body>
  <div class="admin-login-card">
    <span class="admin-pill">Administration &amp; Review Desk</span>
    <h1>Admin Sign In</h1>
    <p class="auth-sub">{{ $siteSettings['site_name'] ?? 'FESCON 2027' }} &middot; Authorized personnel only.</p>

    @if(session('status'))
      <div class="alert alert-info">{{ session('status') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
      @csrf
      <div class="form-group">
        <label for="email">Administrator Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus placeholder="admin@mau.edu.ng" />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control" required />
      </div>

      <div class="form-group">
        <label class="checkbox-row">
          <input type="checkbox" name="remember" />
          <span>Keep me signed in</span>
        </label>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;background:var(--brand-navy);">Sign In to Admin Panel</button>
    </form>

    <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);display:flex;justify-content:space-between;font-size:0.84rem;color:var(--ink-500);">
      <a href="{{ route('home') }}">&larr; Conference Website</a>
      <a href="{{ route('login') }}" style="color:var(--brand-primary);font-weight:600;">Participant Login &rarr;</a>
    </div>
  </div>
</body>
</html>
