@extends('layouts.admin')
@section('title', 'User Management')

@section('content')
<div class="page-header">
  <div>
    <h1>User Management</h1>
    <p>Manage registered participants, reviewers, and administrators.</p>
  </div>
</div>

<!-- Add New User -->
<div class="card">
  <h2 class="card-title">Add New User</h2>
  <form method="POST" action="{{ route('admin.users.store') }}">
    @csrf
    <div class="grid-3">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" required />
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required />
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" minlength="8" required />
      </div>
      <div class="form-group">
        <label>Role</label>
        <select name="role_id" class="form-control" required>
          @foreach($roles as $role)
            <option value="{{ $role->id }}">{{ $role->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="participant_category" class="form-control" required>
          @foreach($categories as $key => $cat)
            <option value="{{ $key }}">{{ $cat['label'] }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Affiliation</label>
        <input type="text" name="affiliation" class="form-control" />
      </div>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
      <label class="checkbox-row">
        <input type="checkbox" name="mark_verified" value="1" checked />
        <span>Mark email as verified immediately</span>
      </label>
      <button type="submit" class="btn btn-primary btn-sm">Create User</button>
    </div>
  </form>
</div>

<!-- Users Table -->
<div class="card">
  <form method="GET" class="filter-bar">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email, affiliation..." />
    <select name="role_id" class="form-control">
      <option value="">All Roles</option>
      @foreach($roles as $role)
        <option value="{{ $role->id }}" @selected((string) request('role_id') === (string) $role->id)>{{ $role->name }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>User</th>
          <th>Role &amp; Category</th>
          <th>Verification</th>
          <th>Activity</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $u)
          <tr>
            <td>
              <strong>{{ $u->name }}</strong>
              <div style="font-size:0.8rem;color:var(--ink-500);">{{ $u->email }}</div>
              <div style="font-size:0.78rem;color:var(--ink-500);">{{ $u->affiliation }}</div>
            </td>
            <td>
              <form method="POST" action="{{ route('admin.users.update', $u) }}" id="user-form-{{ $u->id }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="name" value="{{ $u->name }}" />
                <div style="display:flex;flex-direction:column;gap:6px;">
                  <select name="role_id" class="form-control" style="padding:5px 8px;font-size:0.82rem;">
                    @foreach($roles as $role)
                      <option value="{{ $role->id }}" @selected($u->role_id === $role->id)>{{ $role->name }}</option>
                    @endforeach
                  </select>
                  <select name="participant_category" class="form-control" style="padding:5px 8px;font-size:0.82rem;">
                    @foreach($categories as $key => $cat)
                      <option value="{{ $key }}" @selected($u->participant_category === $key)>{{ $cat['label'] }}</option>
                    @endforeach
                  </select>
                  <select name="is_active" class="form-control" style="padding:5px 8px;font-size:0.82rem;">
                    <option value="1" @selected($u->is_active)>Active</option>
                    <option value="0" @selected(! $u->is_active)>Suspended</option>
                  </select>
                </div>
              </form>
            </td>
            <td>
              @if($u->email_verified_at)
                <span class="badge badge-approved">Verified</span>
              @else
                <span class="badge badge-pending">Unverified</span>
                <div style="margin-top:6px;">
                  <label style="font-size:0.78rem;display:flex;align-items:center;gap:4px;">
                    <input type="checkbox" form="user-form-{{ $u->id }}" name="verify_email" value="1" /> Verify now
                  </label>
                </div>
              @endif
            </td>
            <td style="font-size:0.84rem;">
              {{ $u->abstracts_count }} abstract(s)<br>
              {{ $u->payments_count }} payment(s)
            </td>
            <td style="white-space:nowrap;">
              <button type="submit" form="user-form-{{ $u->id }}" class="btn btn-primary btn-sm">Save</button>
              @if($u->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="display:inline;" onsubmit="return confirm('Delete this user?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div style="margin-top:16px;">{{ $users->links() }}</div>
</div>
@endsection
