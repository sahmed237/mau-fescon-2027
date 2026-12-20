@extends('layouts.admin')
@section('title', 'Payments Management')

@section('content')
<div class="page-header">
  <div>
    <h1>Payments</h1>
    <p>Track Paystack, ZainPay, and Bank Transfer registration payments.</p>
  </div>
</div>

<div class="card">
  <form method="GET" class="filter-bar">
    <select name="gateway" class="form-control">
      <option value="">All Gateways</option>
      <option value="paystack" @selected(request('gateway') === 'paystack')>Paystack</option>
      <option value="zainpay" @selected(request('gateway') === 'zainpay')>ZainPay</option>
      <option value="bank_transfer" @selected(request('gateway') === 'bank_transfer')>Bank Transfer</option>
    </select>
    <select name="status" class="form-control">
      <option value="">All Statuses</option>
      <option value="paid" @selected(request('status') === 'paid')>Paid</option>
      <option value="awaiting_verification" @selected(request('status') === 'awaiting_verification')>Awaiting Verification</option>
      <option value="pending" @selected(request('status') === 'pending')>Pending</option>
      <option value="failed" @selected(request('status') === 'failed')>Failed</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Reference</th>
          <th>Participant</th>
          <th>Gateway</th>
          <th>Amount</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($payments as $pay)
          <tr>
            <td class="col-nowrap">
              <strong>{{ $pay->reference }}</strong>
              @if($pay->gateway_reference)
                <div style="font-size:0.78rem;color:var(--ink-500);">Gateway Ref: {{ $pay->gateway_reference }}</div>
              @endif
            </td>
            <td class="col-nowrap">
              <strong>{{ $pay->user?->name }}</strong>
              <div style="font-size:0.8rem;color:var(--ink-500);">{{ $pay->user?->email }}</div>
            </td>
            <td class="col-nowrap">{{ $pay->gatewayLabel() }}</td>
            <td class="col-nowrap"><strong>{{ $pay->formattedAmount() }}</strong></td>
            <td class="col-nowrap"><span class="badge badge-{{ $pay->status }}">{{ str_replace('_', ' ', $pay->status) }}</span></td>
            <td class="col-nowrap">
              @if($pay->proof_path)
                <a href="{{ route('admin.payments.proof', $pay) }}" class="btn btn-outline btn-sm">Receipt</a>
              @endif
              @if($pay->gateway === 'bank_transfer' && $pay->status !== 'paid')
                <form method="POST" action="{{ route('admin.payments.verify', $pay) }}" style="display:inline;">
                  @csrf
                  <input type="hidden" name="action" value="approve" />
                  <button type="submit" class="btn btn-primary btn-sm">Approve</button>
                </form>
                <form method="POST" action="{{ route('admin.payments.verify', $pay) }}" style="display:inline;">
                  @csrf
                  <input type="hidden" name="action" value="reject" />
                  <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                </form>
              @elseif($pay->status === 'paid')
                <span style="font-size:0.8rem;color:var(--ink-500);">{{ $pay->paid_at?->format('d M Y') }}</span>
              @else
                <span style="font-size:0.8rem;color:var(--ink-500);">Gateway Verified Only</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6" style="text-align:center;color:var(--ink-500);padding:24px;">No payments recorded yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:16px;">{{ $payments->links() }}</div>
</div>
@endsection
