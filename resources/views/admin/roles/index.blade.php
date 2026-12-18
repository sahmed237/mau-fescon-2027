@extends('layouts.admin')
@section('title', 'Roles & Permissions')

@section('content')
<div class="page-header">
  <div>
    <h1>Roles &amp; Permissions</h1>
    <p>Define custom roles and control which admin modules each role can access.</p>
  </div>
</div>

<div class="card">
  <h2 class="card-title">Create New Role</h2>
  <form method="POST" action="{{ route('admin.roles.store') }}">
    @csrf
    <div class="grid-2">
      <div class="form-group">
        <label>Role Name</label>
        <input type="text" name="name" class="form-control" placeholder="e.g. Finance Officer" required />
      </div>
      <div class="form-group">
        <label>Description</label>
        <input type="text" name="description" class="form-control" placeholder="Short summary of responsibilities" />
      </div>
    </div>
    <div class="form-group">
      <label>Permissions</label>
      <div class="grid-3" style="gap:10px;margin-top:8px;">
        @foreach($allPermissions as $permKey => $permLabel)
          <label class="checkbox-row" style="font-size:0.86rem;">
            <input type="checkbox" name="permissions[]" value="{{ $permKey }}" />
            <span>{{ $permLabel }}</span>
          </label>
        @endforeach
      </div>
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Create Role</button>
  </form>
</div>

<div class="grid-2">
  @foreach($roles as $role)
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <div>
          <h3 style="font-size:1.1rem;">{{ $role->name }}</h3>
          <span style="font-size:0.78rem;color:var(--ink-500);">Slug: <code>{{ $role->slug }}</code> &middot; {{ $role->users_count }} user(s)</span>
        </div>
        @if(! in_array($role->slug, ['admin', 'participant'], true))
          <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
          </form>
        @endif
      </div>

      <form method="POST" action="{{ route('admin.roles.update', $role) }}">
        @csrf
        @method('PUT')
        <div class="form-group">
          <label>Name</label>
          <input type="text" name="name" value="{{ $role->name }}" class="form-control" required />
        </div>
        <div class="form-group">
          <label>Description</label>
          <input type="text" name="description" value="{{ $role->description }}" class="form-control" />
        </div>
        <div class="form-group">
          <label>Assigned Permissions</label>
          <div style="display:flex;flex-direction:column;gap:8px;margin-top:6px;">
            @foreach($allPermissions as $permKey => $permLabel)
              <label class="checkbox-row" style="font-size:0.86rem;">
                <input
                  type="checkbox"
                  name="permissions[]"
                  value="{{ $permKey }}"
                  @checked($role->hasPermission($permKey))
                  @disabled($role->slug === 'admin')
                />
                <span>{{ $permLabel }}</span>
              </label>
            @endforeach
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Update Role</button>
      </form>
    </div>
  @endforeach
</div>
@endsection
