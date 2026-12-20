@extends('layouts.participant')
@section('title', 'Payments & Receipts')

@section('content')
<div class="page-header">
  <div>
    <h1>Payments &amp; Receipts</h1>
    <p>Category: <strong>{{ $categoryInfo['label'] }}</strong> &middot; Fee: <strong>{{ $categoryInfo['symbol'] }}{{ number_format($categoryInfo['amount']) }}</strong></p>
  </div>
  <a href="{{ route('participant.abstracts.index') }}" class="btn btn-primary">Go to My Abstracts &rarr;</a>
</div>

<div class="alert alert-info">
  To avoid duplicate payments when submitting multiple abstracts, conference fee payments are initiated per abstract from <a href="{{ route('participant.abstracts.index') }}" style="font-weight:700;text-decoration:underline;">My Abstracts</a>.
</div>

<div class="card">
  <h2 class="card-title">Payment History</h2>
  @if($payments->isEmpty())
    <p style="color:var(--ink-500);font-size:0.9rem;">No payment transactions yet. Visit <a href="{{ route('participant.abstracts.index') }}" style="color:var(--brand-primary-light);font-weight:700;">My Abstracts</a> to pay for an approved abstract.</p>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Reference</th>
            <th>Abstract</th>
            <th>Gateway</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action / Receipt</th>
          </tr>
        </thead>
        <tbody>
          @foreach($payments as $pay)
            <tr>
              <td class="col-nowrap"><strong>{{ $pay->reference }}</strong></td>
              <td class="col-nowrap">
                @if($pay->abstractSubmission)
                  <strong>{{ $pay->abstractSubmission->reference_code }}</strong>
                @else
                  <span style="color:var(--ink-500);">—</span>
                @endif
              </td>
              <td class="col-nowrap">{{ $pay->gatewayLabel() }}</td>
              <td class="col-nowrap"><strong>{{ $pay->formattedAmount() }}</strong></td>
              <td class="col-nowrap"><span class="badge badge-{{ $pay->status }}">{{ str_replace('_', ' ', $pay->status) }}</span></td>
              <td class="col-nowrap">{{ ($pay->paid_at ?? $pay->created_at)->format('d M Y, h:i A') }}</td>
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
