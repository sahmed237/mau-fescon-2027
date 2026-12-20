@extends('layouts.participant')
@section('title', 'My Abstracts')

@section('content')
<div class="page-header">
  <div>
    <h1>My Abstract Submissions</h1>
    <p>Track review status, view version history, and pay registration fees per abstract.</p>
  </div>
  <a href="{{ route('participant.abstracts.create') }}" class="btn btn-primary">+ Submit New Abstract</a>
</div>

<div class="card">
  @if($abstracts->isEmpty())
    <p style="color:var(--ink-500);font-size:0.95rem;">
      You haven't submitted any abstracts yet.
      <a href="{{ route('participant.abstracts.create') }}" style="color:var(--brand-primary);font-weight:700;">Submit an abstract now &rarr;</a>
    </p>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Reference</th>
            <th>Title &amp; Sub-Theme</th>
            <th>Words</th>
            <th>Review Status</th>
            <th>Payment</th>
            <th>Reviewer Notes</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($abstracts as $abs)
            @php
              $paidPay = $abs->paidPayment();
              $awaitingBank = $abs->hasAwaitingVerificationPayment();
              $pendingOnline = $abs->payments->first(fn ($p) => in_array($p->gateway, ['zainpay', 'paystack'], true) && $p->status !== 'paid');
              $canPayThis = ! $paidPay && ! $awaitingBank && ($abs->status === 'approved' || ! $requireApproval);
            @endphp
            <tr>
              <td class="col-nowrap">
                <strong>{{ $abs->reference_code }}</strong>
                <div style="font-size:0.78rem;color:var(--ink-500);">{{ $abs->created_at->format('d M Y') }}</div>
              </td>
              <td class="col-wrap">
                <strong>{{ $abs->title }}</strong>
                <div style="font-size:0.82rem;color:var(--ink-500);">{{ $abs->sub_theme }}</div>
              </td>
              <td class="col-nowrap">{{ $abs->word_count }}</td>
              <td class="col-nowrap"><span class="badge badge-{{ $abs->status }}">{{ $abs->statusLabel() }}</span></td>
              <td class="col-nowrap">
                @if($paidPay)
                  <span class="badge badge-paid">Paid</span>
                @elseif($awaitingBank)
                  <span class="badge badge-awaiting_verification">Awaiting Verification</span>
                @elseif($pendingOnline)
                  <span class="badge badge-pending">Pending</span>
                @else
                  <span class="badge badge-neutral">Unpaid</span>
                @endif
              </td>
              <td style="font-size:0.86rem;color:var(--ink-700);">{{ $abs->reviewer_notes ?: '—' }}</td>
              <td class="col-nowrap">
                <a href="{{ route('participant.abstracts.history', $abs) }}" class="btn btn-outline btn-sm">History</a>
                @if(in_array($abs->status, ['pending', 'revision_requested'], true))
                  <a href="{{ route('participant.abstracts.edit', $abs) }}" class="btn btn-outline btn-sm">Edit</a>
                @endif
                @if($abs->file_path)
                  <a href="{{ route('participant.abstracts.download', $abs) }}" class="btn btn-outline btn-sm">File</a>
                @endif
                @if($paidPay)
                  <a href="{{ route('participant.payments.receipt', $paidPay) }}" class="btn btn-outline btn-sm">Receipt</a>
                @elseif($canPayThis)
                  <a href="{{ route('participant.abstracts.pay', $abs) }}" class="btn btn-accent btn-sm">Pay Fee</a>
                @endif
                @if(! $paidPay && $pendingOnline)
                  <form method="POST" action="{{ route('participant.payments.requery', $pendingOnline) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">I Have Made Payment</button>
                  </form>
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
