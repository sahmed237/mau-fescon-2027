@extends('layouts.participant')
@section('title', 'Pay Fee — ' . $abstract->reference_code)

@section('content')
<div class="page-header">
  <div>
    <h1>Pay Fee for {{ $abstract->reference_code }}</h1>
    <p>{{ $abstract->title }} &middot; Category: <strong>{{ $categoryInfo['label'] }}</strong> ({{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }})</p>
  </div>
  <a href="{{ route('participant.abstracts.index') }}" class="btn btn-outline">&larr; Back to My Abstracts</a>
</div>

<div class="grid-3">
  @if($paystackEnabled)
    <div class="card">
      <span class="badge badge-approved" style="margin-bottom:10px;">Instant Online</span>
      <h3 class="card-title">Pay with Paystack</h3>
      <p style="font-size:0.88rem;color:var(--ink-500);margin-bottom:18px;">Pay securely with Card, Bank Transfer, or USSD via Paystack.</p>
      <form method="POST" action="{{ route('participant.payments.initiate') }}">
        @csrf
        <input type="hidden" name="abstract_submission_id" value="{{ $abstract->id }}" />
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
        <input type="hidden" name="abstract_submission_id" value="{{ $abstract->id }}" />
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
        <input type="hidden" name="abstract_submission_id" value="{{ $abstract->id }}" />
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

@if($attempts->isNotEmpty())
  <div class="card">
    <h2 class="card-title">Previous Attempts for {{ $abstract->reference_code }}</h2>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Reference</th>
            <th>Gateway</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($attempts as $att)
            <tr>
              <td class="col-nowrap"><strong>{{ $att->reference }}</strong></td>
              <td class="col-nowrap">{{ $att->gatewayLabel() }}</td>
              <td class="col-nowrap"><strong>{{ $att->formattedAmount() }}</strong></td>
              <td class="col-nowrap"><span class="badge badge-{{ $att->status }}">{{ str_replace('_', ' ', $att->status) }}</span></td>
              <td class="col-nowrap">
                @if($att->status === 'paid')
                  <a href="{{ route('participant.payments.receipt', $att) }}" class="btn btn-outline btn-sm">View Receipt</a>
                @elseif(in_array($att->gateway, ['zainpay', 'paystack'], true))
                  <form method="POST" action="{{ route('participant.payments.requery', $att) }}" style="display:inline;">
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
  </div>
@endif
@endsection
