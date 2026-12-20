@extends('layouts.participant')
@section('title', 'Overview')

@section('content')
<div class="page-header">
  <div>
    <h1>Welcome back, {{ $user->name }}</h1>
    <p>{{ $user->affiliation }} &middot; <strong>{{ $categoryInfo['label'] }}</strong> ({{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }})</p>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap;">
    <a href="{{ route('participant.abstracts.create') }}" class="btn btn-primary">+ Submit Abstract</a>
    <a href="{{ route('participant.abstracts.index') }}" class="btn btn-accent">Pay Abstract Fee</a>
  </div>
</div>

@php
  $hasApproved = $abstracts->where('status', 'approved')->count() > 0;
  $hasSubmitted = $abstracts->count() > 0;
  $hasPaid = $user->hasPaidRegistration();
@endphp

<!-- Enterprise 3-Step Registration Journey -->
<div class="stepper" aria-label="Conference registration progress">
  <div class="step-card is-done">
    <div class="step-num">&#10003;</div>
    <div>
      <div class="kpi-label">Step 1 &middot; Account Verified</div>
      <div style="font-weight:700;margin-top:3px;color:var(--ink-900);">Email Confirmed</div>
      <div class="kpi-sub">{{ $user->email }}</div>
    </div>
  </div>

  <div class="step-card {{ $hasApproved ? 'is-done' : ($hasSubmitted ? 'is-active' : '') }}">
    <div class="step-num">{{ $hasApproved ? '✓' : '2' }}</div>
    <div>
      <div class="kpi-label">Step 2 &middot; Abstract Review</div>
      <div style="font-weight:700;margin-top:3px;color:var(--ink-900);">
        {{ $hasApproved ? 'Abstract Approved' : ($hasSubmitted ? $abstracts->count() . ' Submitted (Under Review)' : 'Not Submitted Yet') }}
      </div>
      <div class="kpi-sub">{{ $abstracts->where('status', 'approved')->count() }} approved &middot; {{ $abstracts->where('status', 'pending')->count() }} pending</div>
    </div>
  </div>

  <div class="step-card {{ $hasPaid ? 'is-done' : ($canPay ? 'is-active' : '') }}">
    <div class="step-num">{{ $hasPaid ? '✓' : '3' }}</div>
    <div>
      <div class="kpi-label">Step 3 &middot; Registration Payment</div>
      <div style="font-weight:700;margin-top:3px;color:var(--ink-900);">
        @if($hasPaid)
          Fee Paid &amp; Confirmed
        @elseif($payments->where('status', 'awaiting_verification')->count() > 0)
          Awaiting Verification
        @else
          {{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }} Due
        @endif
      </div>
      <div class="kpi-sub">{{ $hasPaid ? 'Official receipt ready' : ($canPay ? 'Pay via Paystack, ZainPay or Bank' : 'Available after abstract approval') }}</div>
    </div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <h2 class="card-title" style="margin:0;">Recent Abstracts</h2>
      <a href="{{ route('participant.abstracts.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    @if($abstracts->isEmpty())
      <p style="color:var(--ink-500);font-size:0.9rem;">No abstracts submitted yet. <a href="{{ route('participant.abstracts.create') }}" style="color:var(--brand-primary-light);font-weight:700;">Submit your first abstract &rarr;</a></p>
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
      <p style="color:var(--ink-500);font-size:0.9rem;">No payments yet. <a href="{{ route('participant.payments.index') }}" style="color:var(--brand-primary-light);font-weight:700;">Proceed to payment &rarr;</a></p>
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
                    <a href="{{ route('participant.payments.receipt', $pay) }}" style="margin-left:6px;font-size:0.8rem;color:var(--brand-primary-light);font-weight:700;">Receipt</a>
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
