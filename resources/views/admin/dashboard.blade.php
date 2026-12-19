@extends('layouts.admin')
@section('title', 'Admin Overview')

@section('content')
<div class="page-header">
  <div>
    <h1>Conference Administration</h1>
    <p>Overview of participants, admin staff, abstract reviews, and payments for {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}.</p>
  </div>
</div>

<!-- Separated KPIs with Icons -->
<div class="kpi-grid" style="grid-template-columns:repeat(5,minmax(0,1fr));">
  <div class="kpi-card">
    <div class="kpi-head">
      <div class="kpi-label">Participants</div>
      <span class="kpi-icon"><i data-lucide="graduation-cap"></i></span>
    </div>
    <div class="kpi-value">{{ $stats['total_participants'] }}</div>
    <div class="kpi-sub">{{ $stats['verified_participants'] }} email verified</div>
  </div>
  <div class="kpi-card" style="border-top-color:var(--brand-navy);">
    <div class="kpi-head">
      <div class="kpi-label">Admin &amp; Staff</div>
      <span class="kpi-icon"><i data-lucide="user-cog"></i></span>
    </div>
    <div class="kpi-value">{{ $stats['total_admins'] }}</div>
    <div class="kpi-sub">{{ $stats['active_admins'] }} active accounts</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-head">
      <div class="kpi-label">Abstracts</div>
      <span class="kpi-icon"><i data-lucide="file-text"></i></span>
    </div>
    <div class="kpi-value">{{ $stats['total_abstracts'] }}</div>
    <div class="kpi-sub">{{ $stats['pending_abstracts'] }} pending &middot; {{ $stats['approved_abstracts'] }} approved</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-head">
      <div class="kpi-label">Payments</div>
      <span class="kpi-icon"><i data-lucide="credit-card"></i></span>
    </div>
    <div class="kpi-value">{{ $stats['paid_payments'] }}</div>
    <div class="kpi-sub">{{ $stats['pending_bank_transfers'] }} bank transfers pending</div>
  </div>
  <div class="kpi-card" style="border-top-color:var(--brand-accent);">
    <div class="kpi-head">
      <div class="kpi-label">Revenue</div>
      <span class="kpi-icon"><i data-lucide="wallet"></i></span>
    </div>
    <div class="kpi-value" style="font-size:1.3rem;">₦{{ number_format($stats['revenue_ngn']) }}</div>
    <div class="kpi-sub">US${{ number_format($stats['revenue_usd'], 2) }} international</div>
  </div>
</div>

<!-- Separate Lists: Participants vs Admin & Staff Users -->
<div class="grid-2">
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <h2 class="card-title" style="margin:0;">Participants ({{ $stats['total_participants'] }})</h2>
      <a href="{{ route('admin.participants.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    @if($recentParticipants->isEmpty())
      <p style="color:var(--ink-500);font-size:0.9rem;">No participants registered yet.</p>
    @else
      <div class="table-wrap">
        <table>
          <thead><tr><th>Participant</th><th>Category</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($recentParticipants as $p)
              <tr>
                <td>
                  <strong>{{ $p->name }}</strong>
                  <div style="font-size:0.78rem;color:var(--ink-500);">{{ $p->email }}</div>
                </td>
                <td style="font-size:0.84rem;">
                  {{ $p->categoryInfo()['label'] }}
                  <div style="font-size:0.76rem;color:var(--ink-500);">{{ $p->abstracts_count }} abstract(s) &middot; {{ $p->payments_count }} payment(s)</div>
                </td>
                <td class="col-nowrap">
                  @if($p->email_verified_at)
                    <span class="badge badge-approved">Verified</span>
                  @else
                    <span class="badge badge-pending">Unverified</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <h2 class="card-title" style="margin:0;">Admin &amp; Staff Users ({{ $stats['total_admins'] }})</h2>
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    @if($adminUsers->isEmpty())
      <p style="color:var(--ink-500);font-size:0.9rem;">No admin users found.</p>
    @else
      <div class="table-wrap">
        <table>
          <thead><tr><th>Admin / Staff</th><th>Role</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($adminUsers as $a)
              <tr>
                <td>
                  <strong>{{ $a->name }}</strong>
                  <div style="font-size:0.78rem;color:var(--ink-500);">{{ $a->email }}</div>
                </td>
                <td><span class="badge badge-neutral">{{ $a->role?->name ?? 'Staff' }}</span></td>
                <td>
                  @if($a->is_active)
                    <span class="badge badge-approved">Active</span>
                  @else
                    <span class="badge badge-rejected">Suspended</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>

<!-- Recent Abstracts & Payments -->
<div class="grid-2">
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <h2 class="card-title" style="margin:0;">Recent Abstract Submissions</h2>
      <a href="{{ route('admin.abstracts.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    @if($recentAbstracts->isEmpty())
      <p style="color:var(--ink-500);font-size:0.9rem;">No abstracts submitted yet.</p>
    @else
      <div class="table-wrap">
        <table>
          <thead><tr><th>Ref</th><th>Title / Author</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($recentAbstracts as $abs)
              <tr>
                <td class="col-nowrap"><a href="{{ route('admin.abstracts.show', $abs) }}" style="font-weight:700;color:var(--brand-primary);">{{ $abs->reference_code }}</a></td>
                <td>
                  <strong>{{ \Illuminate\Support\Str::limit($abs->title, 44) }}</strong>
                  <div style="font-size:0.8rem;color:var(--ink-500);">{{ $abs->user?->name }}</div>
                </td>
                <td class="col-nowrap"><span class="badge badge-{{ $abs->status }}">{{ $abs->statusLabel() }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <h2 class="card-title" style="margin:0;">Recent Payments</h2>
      <a href="{{ route('admin.payments.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    @if($recentPayments->isEmpty())
      <p style="color:var(--ink-500);font-size:0.9rem;">No payments yet.</p>
    @else
      <div class="table-wrap">
        <table>
          <thead><tr><th>Participant</th><th>Method &amp; Amount</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($recentPayments as $pay)
              <tr>
                <td>
                  <strong>{{ $pay->user?->name }}</strong>
                  <div style="font-size:0.78rem;color:var(--ink-500);">{{ $pay->reference }}</div>
                </td>
                <td class="col-nowrap">{{ $pay->gatewayLabel() }} &middot; <strong>{{ $pay->formattedAmount() }}</strong></td>
                <td class="col-nowrap"><span class="badge badge-{{ $pay->status }}">{{ str_replace('_', ' ', $pay->status) }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>
@endsection
