@extends('layouts.admin')
@section('title', 'Participants')

@section('content')
<div class="page-header">
  <div>
    <h1>Conference Participants</h1>
    <p>Manage registered conference attendees, categories, email verification, and payment statuses.</p>
  </div>
</div>

<!-- Participant KPIs -->
<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-head">
      <div class="kpi-label">Total Participants</div>
      <span class="kpi-icon"><i data-lucide="graduation-cap"></i></span>
    </div>
    <div class="kpi-value">{{ $stats['total'] }}</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-head">
      <div class="kpi-label">Email Verified</div>
      <span class="kpi-icon"><i data-lucide="mail-check"></i></span>
    </div>
    <div class="kpi-value">{{ $stats['verified'] }}</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-head">
      <div class="kpi-label">Submitted Abstracts</div>
      <span class="kpi-icon"><i data-lucide="file-text"></i></span>
    </div>
    <div class="kpi-value">{{ $stats['with_abstracts'] }}</div>
  </div>
  <div class="kpi-card" style="border-top-color:var(--brand-accent);">
    <div class="kpi-head">
      <div class="kpi-label">Paid Registrations</div>
      <span class="kpi-icon"><i data-lucide="badge-check"></i></span>
    </div>
    <div class="kpi-value">{{ $stats['paid'] }}</div>
  </div>
</div>

<!-- Add Participant -->
<div class="card">
  <h2 class="card-title">Register New Participant</h2>
  <form method="POST" action="{{ route('admin.participants.store') }}">
    @csrf
    <div class="grid-3">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" required placeholder="e.g. Dr. Amina Bello" />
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
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" placeholder="0803..." />
      </div>
      <div class="form-group">
        <label>Participant Category</label>
        <select name="participant_category" class="form-control" required>
          @foreach($categories as $key => $cat)
            <option value="{{ $key }}">{{ $cat['label'] }} ({{ $cat['symbol'] }}{{ number_format($cat['amount']) }})</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Institution / Affiliation</label>
        <input type="text" name="affiliation" class="form-control" />
      </div>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
      <label class="checkbox-row">
        <input type="checkbox" name="mark_verified" value="1" checked />
        <span>Mark email as verified immediately</span>
      </label>
      <button type="submit" class="btn btn-primary btn-sm">Add Participant</button>
    </div>
  </form>
</div>

<!-- Participants List -->
<div class="card">
  <form method="GET" class="filter-bar">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email, phone, affiliation..." />
    <select name="category" class="form-control">
      <option value="">All Categories</option>
      @foreach($categories as $key => $cat)
        <option value="{{ $key }}" @selected(request('category') === $key)>{{ $cat['label'] }}</option>
      @endforeach
    </select>
    <select name="verified" class="form-control">
      <option value="">All Verification</option>
      <option value="yes" @selected(request('verified') === 'yes')>Verified Only</option>
      <option value="no" @selected(request('verified') === 'no')>Unverified Only</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    @if(request()->hasAny(['search', 'category', 'verified']))
      <a href="{{ route('admin.participants.index') }}" class="btn btn-outline btn-sm">Reset</a>
    @endif
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Participant</th>
          <th>Category &amp; Status</th>
          <th>Email Verification</th>
          <th>Progress</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($participants as $p)
          <tr>
            <td>
              <strong>{{ $p->name }}</strong>
              <div style="font-size:0.8rem;color:var(--ink-500);">{{ $p->email }}</div>
              @if($p->phone || $p->affiliation)
                <div style="font-size:0.78rem;color:var(--ink-500);">{{ $p->phone }} @if($p->phone && $p->affiliation) &middot; @endif {{ $p->affiliation }}</div>
              @endif
            </td>
            <td>
              <form method="POST" action="{{ route('admin.participants.update', $p) }}" id="part-form-{{ $p->id }}">
                @csrf
                @method('PUT')
                <div style="display:flex;flex-direction:column;gap:6px;">
                  <select name="participant_category" class="form-control" style="padding:5px 8px;font-size:0.82rem;">
                    @foreach($categories as $key => $cat)
                      <option value="{{ $key }}" @selected($p->participant_category === $key)>{{ $cat['label'] }}</option>
                    @endforeach
                  </select>
                  <select name="is_active" class="form-control" style="padding:5px 8px;font-size:0.82rem;">
                    <option value="1" @selected($p->is_active)>Active</option>
                    <option value="0" @selected(! $p->is_active)>Suspended</option>
                  </select>
                </div>
              </form>
            </td>
            <td class="col-nowrap">
              @if($p->email_verified_at)
                <span class="badge badge-approved">Verified</span>
              @else
                <span class="badge badge-pending">Unverified</span>
                <div style="margin-top:6px;">
                  <label style="font-size:0.78rem;display:flex;align-items:center;gap:4px;">
                    <input type="checkbox" form="part-form-{{ $p->id }}" name="verify_email" value="1" /> Verify now
                  </label>
                </div>
              @endif
            </td>
            <td class="col-nowrap" style="font-size:0.83rem;">
              <div><strong>{{ $p->abstracts_count }}</strong> abstract(s)</div>
              <div style="margin-top:4px;">
                @if($p->payments->isNotEmpty())
                  <span class="badge badge-paid">Paid</span>
                @else
                  <span class="badge badge-neutral">Unpaid</span>
                @endif
              </div>
            </td>
            <td style="white-space:nowrap;">
              <button type="submit" form="part-form-{{ $p->id }}" class="btn btn-primary btn-sm">Save</button>
              <form method="POST" action="{{ route('admin.participants.destroy', $p) }}" style="display:inline;" onsubmit="return confirm('Delete this participant?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" style="text-align:center;color:var(--ink-500);padding:24px;">No participants found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div style="margin-top:16px;">{{ $participants->links() }}</div>
</div>
@endsection
