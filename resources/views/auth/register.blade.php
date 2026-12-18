@extends('layouts.portal')
@section('title', 'Participant Sign Up')
@section('main_class', 'auth-wrap')

@section('content')
<div class="auth-card">
  <h1>Conference Sign Up</h1>
  <p class="auth-sub">Register to submit your abstract and pay your conference fee.</p>

  <form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="form-group">
      <label for="name">Full Name (with Title)</label>
      <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="e.g. Dr. Amina Bello" required />
    </div>

    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@university.edu.ng" required />
    </div>

    <div class="form-group">
      <label for="phone">Phone Number</label>
      <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="e.g. 08031234567" required />
    </div>

    <div class="form-group">
      <label for="affiliation">Institution / Affiliation</label>
      <input type="text" id="affiliation" name="affiliation" value="{{ old('affiliation') }}" class="form-control" placeholder="University, Agency, or Organization" required />
    </div>

    <div class="form-group">
      <label for="participant_category">Participant Category</label>
      <select id="participant_category" name="participant_category" class="form-control" required>
        @foreach($categories as $key => $cat)
          <option value="{{ $key }}" @selected(old('participant_category') === $key)>
            {{ $cat['label'] }} — {{ $cat['symbol'] }}{{ number_format($cat['amount']) }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="grid-2" style="gap:12px;">
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control" minlength="8" required />
      </div>
      <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" required />
      </div>
    </div>

    <button type="submit" class="btn btn-primary" style="width:100%;">Create Account &amp; Verify Email</button>
  </form>

  <p style="margin-top:18px;font-size:0.9rem;color:var(--ink-500);text-align:center;">
    Already registered?
    <a href="{{ route('login') }}" style="color:var(--brand-primary);font-weight:700;">Sign in here</a>
  </p>
</div>
@endsection
