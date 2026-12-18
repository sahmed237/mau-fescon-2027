@extends('layouts.portal')
@section('title', 'Sign In')
@section('main_class', 'auth-wrap')

@section('content')
<div class="auth-card">
  <h1>Participant Sign In</h1>
  <p class="auth-sub">Access your participant portal to submit abstracts and manage registration payment.</p>

  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus />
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

    <button type="submit" class="btn btn-primary" style="width:100%;">Sign In</button>
  </form>

  <p style="margin-top:18px;font-size:0.9rem;color:var(--ink-500);text-align:center;">
    New to {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}?
    <a href="{{ route('register') }}" style="color:var(--brand-primary);font-weight:700;">Create an account</a>
  </p>
</div>
@endsection
