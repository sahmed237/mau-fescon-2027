@extends('layouts.portal')
@section('title', 'Verify Your Email')
@section('main_class', 'auth-wrap')

@section('content')
<div class="auth-card">
  <h1>Verify Your Email</h1>
  <p class="auth-sub">
    We sent a verification link to <strong>{{ auth()->user()->email }}</strong>.
    Please click the link in your inbox to activate your account and receive your registration confirmation.
  </p>

  <form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button type="submit" class="btn btn-primary" style="width:100%;">Resend Verification Email</button>
  </form>

  <p class="form-hint" style="margin-top:14px;text-align:center;">
    Didn't receive the email? Check your spam/junk folder, or contact us at
    <a href="mailto:{{ $siteSettings['contact_email'] ?? 'fescon@mau.edu.ng' }}" style="color:var(--brand-primary);font-weight:600;">{{ $siteSettings['contact_email'] ?? 'fescon@mau.edu.ng' }}</a>.
  </p>
</div>
@endsection
