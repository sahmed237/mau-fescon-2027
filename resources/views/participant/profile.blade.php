@extends('layouts.participant')
@section('title', 'My Profile')

@section('content')
<div class="page-header">
  <div>
    <h1>My Profile</h1>
    <p>View your registration details or update your contact information and password.</p>
  </div>
</div>

@php
  $startEditing = $errors->hasAny(['name', 'phone', 'affiliation']);
@endphp

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:18px;">
      <h2 class="card-title" style="margin:0;">Personal &amp; Registration Details</h2>
      <button type="button" id="toggleProfileEditBtn" class="btn btn-outline btn-sm">
        {{ $startEditing ? 'Cancel Edit' : 'Edit Profile' }}
      </button>
    </div>

    <form method="POST" action="{{ route('participant.profile.update') }}" id="profileEditForm">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="name">Full Name</label>
        <input
          type="text"
          id="name"
          name="name"
          value="{{ old('name', $user->name) }}"
          data-original="{{ $user->name }}"
          class="form-control profile-editable"
          required
          @disabled(! $startEditing)
        />
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" value="{{ $user->email }}" class="form-control" disabled style="background:var(--bg-subtle);opacity:0.8;" />
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input
          type="text"
          id="phone"
          name="phone"
          value="{{ old('phone', $user->phone) }}"
          data-original="{{ $user->phone }}"
          class="form-control profile-editable"
          required
          @disabled(! $startEditing)
        />
      </div>

      <div class="form-group">
        <label for="affiliation">Institution / Affiliation</label>
        <input
          type="text"
          id="affiliation"
          name="affiliation"
          value="{{ old('affiliation', $user->affiliation) }}"
          data-original="{{ $user->affiliation }}"
          class="form-control profile-editable"
          required
          @disabled(! $startEditing)
        />
      </div>

      <div class="form-group">
        <label>Participant Category</label>
        <input
          type="text"
          value="{{ $categoryInfo['label'] }} — {{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }}"
          class="form-control"
          disabled
          style="background:var(--bg-subtle);opacity:0.85;font-weight:600;"
        />
        <div class="form-hint">Participant category cannot be changed here. Contact the conference desk if an adjustment is required.</div>
      </div>

      <div id="profileSaveActions" style="display:{{ $startEditing ? 'flex' : 'none' }};gap:10px;margin-top:16px;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <button type="button" id="cancelProfileEditBtn" class="btn btn-outline">Cancel</button>
      </div>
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

<script>
  (function () {
    const toggleBtn = document.getElementById('toggleProfileEditBtn');
    const cancelBtn = document.getElementById('cancelProfileEditBtn');
    const actionsRow = document.getElementById('profileSaveActions');
    const editableFields = document.querySelectorAll('.profile-editable');
    let isEditing = {{ $startEditing ? 'true' : 'false' }};

    function applyEditState(editing, resetValues = false) {
      isEditing = editing;
      editableFields.forEach((field) => {
        field.disabled = !editing;
        field.style.background = editing ? 'var(--bg-card)' : 'var(--bg-subtle)';
        if (resetValues && field.dataset.original !== undefined) {
          field.value = field.dataset.original;
        }
      });
      actionsRow.style.display = editing ? 'flex' : 'none';
      toggleBtn.textContent = editing ? 'Cancel Edit' : 'Edit Profile';
      if (editing && editableFields[0]) {
        editableFields[0].focus();
      }
    }

    // Initialize visual state on load
    applyEditState(isEditing, false);

    toggleBtn.addEventListener('click', () => {
      applyEditState(!isEditing, isEditing);
    });

    cancelBtn.addEventListener('click', () => {
      applyEditState(false, true);
    });
  })();
</script>
@endsection
