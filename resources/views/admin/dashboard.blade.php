@extends('layouts.admin')
@section('title', 'Admin Overview')

@section('content')
<div class="page-header">
  <div>
    <h1>Conference Administration</h1>
    <p>Overview of registrations, abstract reviews, and payments for {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}.</p>
  </div>
</div>

<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-label">Registered Users</div>
    <div class="kpi-value">{{ $stats['total_users'] }}</div>
    <div class="kpi-sub">{{ $stats['verified_users'] }} email verified</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Abstracts Submitted</div>
    <div class="kpi-value">{{ $stats['total_abstracts'] }}</div>
    <div class="kpi-sub">{{ $stats['pending_abstracts'] }} pending &middot; {{ $stats['approved_abstracts'] }} approved</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Confirmed Payments</div>
    <div class="kpi-value">{{ $stats['paid_payments'] }}</div>
    <div class="kpi-sub">{{ $stats['pending_bank_transfers'] }} bank transfers awaiting review</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Revenue Collected</div>
    <div class="kpi-value" style="font-size:1.35rem;">₦{{ number_format($stats['revenue_ngn']) }}</div>
    <div class="kpi-sub">US${{ number_format($stats['revenue_usd'], 2) }} international</div>
  </div>
</div>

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
                <td><a href="{{ route('admin.abstracts.show', $abs) }}" style="font-weight:700;color:var(--brand-primary);">{{ $abs->reference_code }}</a></td>
                <td>
                  <strong>{{ \Illuminate\Support\Str::limit($abs->title, 44) }}</strong>
                  <div style="font-size:0.8rem;color:var(--ink-500);">{{ $abs->user?->name }}</div>
                </td>
                <td><span class="badge badge-{{ $abs->status }}">{{ $abs->statusLabel() }}</span></td>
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
                <td>{{ $pay->gatewayLabel() }} &middot; <strong>{{ $pay->formattedAmount() }}</strong></td>
                <td><span class="badge badge-{{ $pay->status }}">{{ str_replace('_', ' ', $pay->status) }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>
@endsection
