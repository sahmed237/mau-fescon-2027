@extends('layouts.admin')
@section('title', 'Admin Users')

@section('content')
<div class="page-header">
  <div>
    <h1>Admin &amp; Staff Users</h1>
    <p>Manage administrators, abstract reviewers, and custom conference staff accounts. Conference attendees are managed on the <a href="{{ route('admin.participants.index') }}" style="color:var(--brand-primary-light);font-weight:600;">Participants</a> page.</p>
  </div>
</div>

<!-- Add Admin / Staff User -->
<div class="card">
  <h2 class="card-title">Add Admin / Staff Account</h2>
  <form method="POST" action="{{ route('admin.users.store') }}">
    @csrf
    <div class="grid-3">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" required placeholder="e.g. Prof. N. A. Udeani" />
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
        <label>Staff Role</label>
        <select name="role_id" class="form-control" required>
          @foreach($roles as $role)
            <option value="{{ $role->id }}">{{ $role->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Phone (Optional)</label>
        <input type="text" name="phone" class="form-control" />
      </div>
      <div class="form-group">
        <label>Department / Affiliation</label>
        <input type="text" name="affiliation" class="form-control" />
      </div>
    </div>
    <div style="display:flex;justify-content:flex-end;">
      <button type="submit" class="btn btn-primary btn-sm">Create Staff Account</button>
    </div>
  </form>
</div>

<!-- Admin Users Table -->
<div class="card">
  <form method="GET" class="filter-bar">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search admin name or email..." />
    <select name="role_id" class="form-control">
      <option value="">All Staff Roles</option>
      @foreach($roles as $role)
        <option value="{{ $role->id }}" @selected((string) request('role_id') === (string) $role->id)>{{ $role->name }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    @if(request()->hasAny(['search', 'role_id']))
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">Reset</a>
    @endif
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Staff Member</th>
          <th>Assigned Role</th>
          <th>Account Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $u)
          <tr>
            <td>
              <strong>{{ $u->name }}</strong>
              <div style="font-size:0.8rem;color:var(--ink-500);">{{ $u->email }}</div>
              @if($u->affiliation)
                <div style="font-size:0.78rem;color:var(--ink-500);">{{ $u->affiliation }}</div>
              @endif
            </td>
            <td>
              <form method="POST" action="{{ route('admin.users.update', $u) }}" id="user-form-{{ $u->id }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="name" value="{{ $u->name }}" />
                <select name="role_id" class="form-control" style="padding:6px 10px;font-size:0.84rem;max-width:210px;">
                  @foreach($roles as $role)
                    <option value="{{ $role->id }}" @selected($u->role_id === $role->id)>{{ $role->name }}</option>
                  @endforeach
                </select>
              </form>
            </td>
            <td>
              <select form="user-form-{{ $u->id }}" name="is_active" class="form-control" style="padding:6px 10px;font-size:0.84rem;max-width:150px;">
                <option value="1" @selected($u->is_active)>Active</option>
                <option value="0" @selected(! $u->is_active)>Suspended</option>
              </select>
            </td>
            <td style="white-space:nowrap;">
              <button type="submit" form="user-form-{{ $u->id }}" class="btn btn-primary btn-sm">Save</button>
              @if($u->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="display:inline;" onsubmit="return confirm('Delete this admin account?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="4" style="text-align:center;color:var(--ink-500);padding:24px;">No admin users found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div style="margin-top:16px;">{{ $users->links() }}</div>
</div>
@endsection
