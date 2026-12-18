@extends('layouts.participant')
@section('title', 'My Profile')

@section('content')
<div class="page-header">
  <div>
    <h1>My Participant Profile</h1>
    <p>Update your personal details, institution affiliation, or account password.</p>
  </div>
</div>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h2 class="card-title">Personal &amp; Registration Details</h2>
    <form method="POST" action="{{ route('participant.profile.update') }}">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required />
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" value="{{ $user->email }}" class="form-control" disabled style="background:#f1f5f9;" />
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required />
      </div>

      <div class="form-group">
        <label for="affiliation">Institution / Affiliation</label>
        <input type="text" id="affiliation" name="affiliation" value="{{ old('affiliation', $user->affiliation) }}" class="form-control" required />
      </div>

      <div class="form-group">
        <label for="participant_category">Participant Category</label>
        <select id="participant_category" name="participant_category" class="form-control" @disabled($hasPaid)>
          @foreach($categories as $key => $cat)
            <option value="{{ $key }}" @selected(old('participant_category', $user->participant_category) === $key)>
              {{ $cat['label'] }} — {{ $cat['symbol'] }}{{ number_format($cat['amount']) }}
            </option>
          @endforeach
        </select>
        @if($hasPaid)
          <div class="form-hint">Category is locked because registration payment has been confirmed.</div>
        @endif
      </div>

      <button type="submit" class="btn btn-primary">Save Profile</button>
    </form>
  </div>

  <div class="card">
    <h2 class="card-title">Change Password</h2>
    <form method="POST" action="{{ route('participant.profile.password') }}">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="current_password">Current Password</label>
        <input type="password" id="current_password" name="current_password" class="form-control" required />
      </div>

      <div class="form-group">
        <label for="password">New Password</label>
        <input type="password" id="password" name="password" class="form-control" minlength="8" required />
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirm New Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" required />
      </div>

      <button type="submit" class="btn btn-outline">Update Password</button>
    </form>
  </div>
</div>
@endsection
