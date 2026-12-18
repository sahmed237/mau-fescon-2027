@extends('layouts.participant')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
  <div>
    <h1>Welcome, {{ $user->name }}</h1>
    <p>{{ $user->affiliation }} &middot; <strong>{{ $categoryInfo['label'] }}</strong> ({{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }})</p>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap;">
    <a href="{{ route('participant.abstracts.create') }}" class="btn btn-primary">+ Submit Abstract</a>
    <a href="{{ route('participant.payments.index') }}" class="btn btn-accent">Make Payment</a>
  </div>
</div>

<!-- Participant Journey Steps -->
<div class="kpi-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));">
  <div class="kpi-card">
    <div class="kpi-label">1 &middot; Registration</div>
    <div class="kpi-value" style="font-size:1.25rem;color:#15803d;">Verified &#10003;</div>
    <div class="kpi-sub">{{ $user->email }}</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">2 &middot; Abstracts</div>
    <div class="kpi-value" style="font-size:1.25rem;">{{ $abstracts->count() }} Submitted</div>
    <div class="kpi-sub">{{ $abstracts->where('status', 'approved')->count() }} Approved &middot; {{ $abstracts->where('status', 'pending')->count() }} Pending</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">3 &middot; Registration Fee</div>
    @if($user->hasPaidRegistration())
      <div class="kpi-value" style="font-size:1.25rem;color:#15803d;">Paid &#10003;</div>
      <div class="kpi-sub">Conference seat confirmed</div>
    @elseif($payments->where('status', 'awaiting_verification')->count() > 0)
      <div class="kpi-value" style="font-size:1.25rem;color:#b45309;">Pending Verification</div>
      <div class="kpi-sub">Bank receipt under review</div>
    @else
      <div class="kpi-value" style="font-size:1.25rem;">{{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }}</div>
      <div class="kpi-sub">{{ $canPay ? 'Ready to pay' : 'Waiting for abstract approval' }}</div>
    @endif
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <h2 class="card-title" style="margin:0;">Recent Abstracts</h2>
      <a href="{{ route('participant.abstracts.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    @if($abstracts->isEmpty())
      <p style="color:var(--ink-500);font-size:0.9rem;">No abstracts submitted yet. <a href="{{ route('participant.abstracts.create') }}" style="color:var(--brand-primary);font-weight:700;">Submit your first abstract &rarr;</a></p>
    @else
      <div class="table-wrap">
        <table>
          <thead><tr><th>Ref</th><th>Title</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($abstracts->take(5) as $abs)
              <tr>
                <td><strong>{{ $abs->reference_code }}</strong></td>
                <td>{{ \Illuminate\Support\Str::limit($abs->title, 42) }}</td>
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
      <a href="{{ route('participant.payments.index') }}" class="btn btn-outline btn-sm">Manage Payments</a>
    </div>
    @if($payments->isEmpty())
      <p style="color:var(--ink-500);font-size:0.9rem;">No payments yet. <a href="{{ route('participant.payments.index') }}" style="color:var(--brand-primary);font-weight:700;">Proceed to payment &rarr;</a></p>
    @else
      <div class="table-wrap">
        <table>
          <thead><tr><th>Ref</th><th>Amount</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($payments->take(5) as $pay)
              <tr>
                <td><strong>{{ $pay->reference }}</strong></td>
                <td>{{ $pay->formattedAmount() }}</td>
                <td>
                  <span class="badge badge-{{ $pay->status }}">{{ str_replace('_', ' ', $pay->status) }}</span>
                  @if($pay->status === 'paid')
                    <a href="{{ route('participant.payments.receipt', $pay) }}" style="margin-left:6px;font-size:0.8rem;color:var(--brand-primary);font-weight:700;">Receipt</a>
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
@endsection
