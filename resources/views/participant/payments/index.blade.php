@extends('layouts.participant')
@section('title', 'Payments & Receipts')

@section('content')
<div class="page-header">
  <div>
    <h1>Payments &amp; Receipts</h1>
    <p>Category: <strong>{{ $categoryInfo['label'] }}</strong> &middot; Fee: <strong>{{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }}</strong></p>
  </div>
</div>

@if($user->hasPaidRegistration())
  <div class="alert alert-success">
    <strong>Payment Confirmed!</strong> Your conference registration fee has been paid and verified. You can print your receipt below.
  </div>
@elseif(! $canPay)
  <div class="alert alert-warning">
    <strong>Abstract Approval Required:</strong> Your abstract must be approved by the review committee before you can proceed to payment.
  </div>
@else
  @php
    $pendingOnline = $payments->first(fn ($p) => in_array($p->gateway, ['zainpay', 'paystack'], true) && $p->status !== 'paid');
  @endphp

  @if($pendingOnline)
    <div class="alert alert-info" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
      <div>
        <strong>Already completed your {{ $pendingOnline->gatewayLabel() }} payment?</strong>
        <span style="display:block;font-size:0.84rem;">Reference: <code>{{ $pendingOnline->reference }}</code> — click to re-query the gateway and update your status.</span>
      </div>
      <form method="POST" action="{{ route('participant.payments.requery', $pendingOnline) }}">
        @csrf
        <button type="submit" class="btn btn-primary btn-sm">I Have Made Payment</button>
      </form>
    </div>
  @endif

  @if($approvedAbstract)
    <div class="alert alert-info">
      Your abstract <strong>{{ $approvedAbstract->reference_code }}</strong> ("{{ $approvedAbstract->title }}") is approved! Choose a payment method below.
    </div>
  @endif

  <div class="grid-3">
    @if($paystackEnabled)
      <div class="card">
        <span class="badge badge-approved" style="margin-bottom:10px;">Instant Online</span>
        <h3 class="card-title">Pay with Paystack</h3>
        <p style="font-size:0.88rem;color:var(--ink-500);margin-bottom:18px;">Pay securely with Card, Bank Transfer, or USSD via Paystack.</p>
        <form method="POST" action="{{ route('participant.payments.initiate') }}">
          @csrf
          <input type="hidden" name="gateway" value="paystack" />
          <button type="submit" class="btn btn-primary" style="width:100%;">
            Pay {{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }} via Paystack
          </button>
        </form>
      </div>
    @endif

    @if($zainpayEnabled)
      <div class="card">
        <span class="badge badge-revision_requested" style="margin-bottom:10px;">Instant Online</span>
        <h3 class="card-title">Pay with ZainPay</h3>
        <p style="font-size:0.88rem;color:var(--ink-500);margin-bottom:18px;">Pay securely with Card or Virtual Account via ZainPay.</p>
        <form method="POST" action="{{ route('participant.payments.initiate') }}">
          @csrf
          <input type="hidden" name="gateway" value="zainpay" />
          <button type="submit" class="btn btn-accent" style="width:100%;">
            Pay {{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }} via ZainPay
          </button>
        </form>
      </div>
    @endif

    @if($bankEnabled)
      <div class="card">
        <span class="badge badge-pending" style="margin-bottom:10px;">Manual Verification</span>
        <h3 class="card-title">Direct Bank Transfer</h3>
        <div style="font-size:0.86rem;background:var(--bg-subtle);border:1px solid var(--border);border-radius:8px;padding:10px 12px;margin-bottom:14px;">
          <div><strong>Bank:</strong> {{ $siteSettings['bank_name'] }}</div>
          <div><strong>Account Name:</strong> {{ $siteSettings['bank_account_name'] }}</div>
          <div><strong>Account No:</strong> <code>{{ $siteSettings['bank_account_number'] }}</code></div>
        </div>
        <form method="POST" action="{{ route('participant.payments.initiate') }}" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="gateway" value="bank_transfer" />
          <div class="form-group">
            <label for="bank_reference">Transfer Reference / Teller No.</label>
            <input type="text" id="bank_reference" name="bank_reference" class="form-control" required placeholder="e.g. FBN-123456789" />
          </div>
          <div class="form-group">
            <label for="proof">Upload Receipt (JPG, PNG, PDF)</label>
            <input type="file" id="proof" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required />
          </div>
          <button type="submit" class="btn btn-outline" style="width:100%;">Submit Bank Transfer Proof</button>
        </form>
      </div>
    @endif
  </div>
@endif

<div class="card">
  <h2 class="card-title">Payment History</h2>
  @if($payments->isEmpty())
    <p style="color:var(--ink-500);font-size:0.9rem;">No payment transactions yet.</p>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Reference</th>
            <th>Gateway</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>
            <th>Receipt</th>
          </tr>
        </thead>
        <tbody>
          @foreach($payments as $pay)
            <tr>
              <td><strong>{{ $pay->reference }}</strong></td>
              <td>{{ $pay->gatewayLabel() }}</td>
              <td><strong>{{ $pay->formattedAmount() }}</strong></td>
              <td><span class="badge badge-{{ $pay->status }}">{{ str_replace('_', ' ', $pay->status) }}</span></td>
              <td>{{ ($pay->paid_at ?? $pay->created_at)->format('d M Y, h:i A') }}</td>
              <td class="col-nowrap">
                @if($pay->status === 'paid')
                  <a href="{{ route('participant.payments.receipt', $pay) }}" class="btn btn-outline btn-sm">View Receipt</a>
                @elseif(in_array($pay->gateway, ['zainpay', 'paystack'], true))
                  <form method="POST" action="{{ route('participant.payments.requery', $pay) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">I Have Made Payment</button>
                  </form>
                @else
                  <span style="color:var(--ink-500);font-size:0.82rem;">Awaiting Admin</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
