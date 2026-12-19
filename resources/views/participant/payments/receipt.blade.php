@extends('layouts.participant')
@section('title', 'Payment Receipt ' . $payment->reference)

@section('content')
<div class="page-header no-print">
  <div>
    <h1>Official Payment Receipt</h1>
    <p>Reference: <strong>{{ $payment->reference }}</strong></p>
  </div>
  <div style="display:flex;gap:10px;">
    <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
    <a href="{{ route('participant.payments.index') }}" class="btn btn-outline">&larr; Back to Payments</a>
  </div>
</div>

<div class="card" style="max-width:720px;">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid var(--brand-primary);padding-bottom:18px;margin-bottom:20px;gap:16px;">
    <div>
      <div style="font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--brand-primary);font-weight:700;">
        Faculty of Environmental Sciences &middot; Modibbo Adama University, Yola
      </div>
      <h2 style="font-family:var(--font-display);font-size:1.5rem;margin-top:4px;">{{ $siteSettings['site_name'] ?? 'FESCON 2027' }} Receipt</h2>
      <div style="font-size:0.85rem;color:var(--ink-500);">{{ $siteSettings['conference_dates'] ?? '5 – 8 May 2027' }}</div>
    </div>
    <span class="badge badge-paid" style="font-size:0.85rem;padding:6px 14px;">PAID</span>
  </div>

  <div class="grid-2" style="margin-bottom:20px;font-size:0.92rem;">
    <div>
      <div style="color:var(--ink-500);font-size:0.78rem;text-transform:uppercase;font-weight:700;">Participant</div>
      <strong>{{ $user->name }}</strong>
      <div>{{ $user->email }}</div>
      <div>{{ $user->affiliation }}</div>
    </div>
    <div>
      <div style="color:var(--ink-500);font-size:0.78rem;text-transform:uppercase;font-weight:700;">Transaction</div>
      <div><strong>Receipt Ref:</strong> {{ $payment->reference }}</div>
      <div><strong>Method:</strong> {{ $payment->gatewayLabel() }}</div>
      <div><strong>Date Paid:</strong> {{ $payment->paid_at?->format('d M Y, h:i A') }}</div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>Description</th>
        <th>Category</th>
        <th style="text-align:right;">Amount Paid</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>International Conference Registration Fee ({{ $siteSettings['site_name'] ?? 'FESCON 2027' }})</td>
        <td>{{ $user->categoryInfo()['label'] }}</td>
        <td style="text-align:right;font-size:1.1rem;"><strong>{{ $payment->formattedAmount() }}</strong></td>
      </tr>
    </tbody>
  </table>
</div>
@endsection
