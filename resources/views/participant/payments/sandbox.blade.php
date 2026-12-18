@extends('layouts.participant')
@section('title', 'Payment Sandbox')

@section('content')
<div class="card" style="max-width:520px;margin:20px auto;">
  <span class="badge badge-pending" style="margin-bottom:10px;">Test / Sandbox Checkout</span>
  <h1 style="font-family:var(--font-display);font-size:1.6rem;margin-bottom:8px;">{{ $payment->gatewayLabel() }} Checkout</h1>
  <p style="font-size:0.9rem;color:var(--ink-500);margin-bottom:18px;">
    Live API keys for {{ $payment->gatewayLabel() }} are not configured yet. Simulate a payment outcome below to test the full confirmation workflow.
  </p>

  <div style="background:#f8faf9;border:1px solid var(--border);border-radius:10px;padding:14px;margin-bottom:20px;font-size:0.9rem;">
    <div><strong>Reference:</strong> {{ $payment->reference }}</div>
    <div><strong>Amount:</strong> {{ $payment->formattedAmount() }}</div>
    <div><strong>Gateway:</strong> {{ $payment->gatewayLabel() }}</div>
  </div>

  <form method="POST" action="{{ route('participant.payments.sandbox.complete', $payment) }}" style="display:flex;gap:10px;">
    @csrf
    <button type="submit" name="action" value="success" class="btn btn-primary" style="flex:1;">Simulate Successful Payment</button>
    <button type="submit" name="action" value="fail" class="btn btn-outline">Cancel</button>
  </form>
</div>
@endsection
