@extends('layouts.participant')
@section('title', 'Official Receipt ' . $payment->reference)

@section('content')
<style>
  .receipt-sheet {
    max-width: 820px;
    margin: 0 auto;
    background: #ffffff;
    color: #0f172a;
    border: 1px solid #d7e2db;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(10, 49, 37, 0.1);
    position: relative;
  }
  .receipt-top {
    background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-navy) 100%);
    color: #ffffff;
    padding: 30px 34px;
    border-bottom: 5px solid var(--brand-accent);
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: start;
    gap: 24px;
  }
  .receipt-org {
    font-size: 0.74rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--brand-accent);
    margin-bottom: 6px;
  }
  .receipt-title {
    font-size: 1.55rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #ffffff;
    margin-bottom: 4px;
  }
  .receipt-sub {
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.78);
  }
  .receipt-stamp {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    text-align: right;
    white-space: nowrap;
  }
  .paid-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #16a34a;
    color: #ffffff;
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 7px 16px;
    border-radius: 999px;
    box-shadow: 0 6px 16px rgba(22, 163, 74, 0.35);
  }
  .receipt-ref-code {
    margin-top: 10px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 0.92rem;
    font-weight: 700;
    color: #ffffff;
  }
  .receipt-body {
    padding: 30px 34px;
  }
  .receipt-meta-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
    padding-bottom: 22px;
    border-bottom: 1px solid #e2e8f0;
  }
  .r-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #64748b;
    margin-bottom: 6px;
  }
  .r-strong {
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
  }
  .r-muted {
    font-size: 0.88rem;
    color: #475569;
    margin-top: 2px;
  }
  .abstract-highlight {
    background: #f5f9f6;
    border: 1px solid #cfe2d5;
    border-left: 4px solid var(--brand-primary);
    border-radius: 10px;
    padding: 14px 18px;
    margin-bottom: 24px;
  }
  .receipt-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 24px;
  }
  .receipt-table th {
    background: #f8fafc;
    color: #475569;
    font-size: 0.74rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    padding: 11px 14px;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
  }
  .receipt-table td {
    padding: 15px 14px;
    border-bottom: 1px solid #e2e8f0;
    color: #0f172a;
    font-size: 0.92rem;
  }
  .receipt-total-row td {
    background: #f8faf9;
    font-weight: 800;
    font-size: 1.05rem;
    border-bottom: 2px solid var(--brand-primary);
  }
  .receipt-footer-verify {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    padding: 16px 20px;
  }
  .qr-box {
    background: #ffffff;
    padding: 8px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    line-height: 0;
    flex-shrink: 0;
  }
  .receipt-signoff {
    margin-top: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 0.78rem;
    color: #64748b;
  }
  @media (max-width: 640px) {
    .receipt-top, .receipt-body { padding: 22px 18px; }
    .receipt-top { grid-template-columns: 1fr; gap: 16px; }
    .receipt-meta-grid { grid-template-columns: 1fr; }
    .receipt-stamp { align-items: flex-start; text-align: left; }
  }
  @media print {
    body { background: #ffffff !important; }
    .receipt-sheet {
      box-shadow: none !important;
      border: 1px solid #cbd5e1 !important;
      border-radius: 0 !important;
      max-width: 100% !important;
    }
  }
</style>

<div class="page-header no-print">
  <div>
    <h1>Official Payment Receipt</h1>
    <p>Reference: <strong>{{ $payment->reference }}</strong></p>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap;">
    <a href="{{ $verifyUrl }}" target="_blank" rel="noopener" class="btn btn-outline">Public Verify Page</a>
    <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
    <a href="{{ route('participant.payments.index') }}" class="btn btn-outline">&larr; Payment History</a>
  </div>
</div>

<div class="receipt-sheet">
  <div class="receipt-top">
    <div>
      <div class="receipt-org">Faculty of Environmental Sciences &middot; Modibbo Adama University, Yola</div>
      <div class="receipt-title">{{ $siteSettings['site_name'] ?? 'FESCON 2027' }} Official Receipt</div>
      <div class="receipt-sub">
        International Conference on {{ $siteSettings['conference_title'] ?? 'Environmental Sustainability, Security and Development' }}
        &middot; {{ $siteSettings['conference_dates'] ?? '5 – 8 May 2027' }}
      </div>
    </div>

    <div class="receipt-stamp">
      <span class="paid-pill">&#10003; Payment Confirmed</span>
      <div class="receipt-ref-code">{{ $payment->reference }}</div>
    </div>
  </div>

  <div class="receipt-body">
    <div class="receipt-meta-grid">
      <div>
        <div class="r-label">Billed To (Participant)</div>
        <div class="r-strong">{{ $user->name }}</div>
        <div class="r-muted">{{ $user->email }} @if($user->phone) &middot; {{ $user->phone }} @endif</div>
        <div class="r-muted">{{ $user->affiliation }}</div>
      </div>

      <div>
        <div class="r-label">Transaction Details</div>
        <div class="r-muted"><strong>Payment Method:</strong> {{ $payment->gatewayLabel() }}</div>
        @if($payment->gateway_reference)
          <div class="r-muted"><strong>Ref:</strong> <span style="font-family:ui-monospace,monospace;">{{ $payment->gateway_reference }}</span></div>
        @endif
        <div class="r-muted"><strong>Date Confirmed:</strong> {{ $payment->paid_at?->format('d M Y, h:i A') }}</div>
        <div class="r-muted"><strong>Category:</strong> {{ $user->categoryInfo()['label'] }}</div>
      </div>
    </div>

    @if($payment->abstractSubmission)
      <div class="abstract-highlight">
        <div class="r-label" style="color:var(--brand-primary);">Associated Abstract Submission &middot; {{ $payment->abstractSubmission->reference_code }}</div>
        <div style="font-weight:700;font-size:0.98rem;color:#0f172a;">{{ $payment->abstractSubmission->title }}</div>
        <div style="font-size:0.82rem;color:#475569;margin-top:3px;">{{ $payment->abstractSubmission->sub_theme }}</div>
      </div>
    @endif

    <table class="receipt-table">
      <thead>
        <tr>
          <th>Item Description</th>
          <th>Participant Category</th>
          <th style="text-align:right;">Amount</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <strong>Conference Registration Fee</strong>
            @if($payment->abstractSubmission)
              <div style="font-size:0.8rem;color:#64748b;margin-top:2px;">
                Abstract Ref: {{ $payment->abstractSubmission->reference_code }}
              </div>
            @endif
          </td>
          <td>{{ $user->categoryInfo()['label'] }}</td>
          <td style="text-align:right;">{{ $payment->formattedAmount() }}</td>
        </tr>
        <tr class="receipt-total-row">
          <td colspan="2" style="text-align:right;">Total Paid</td>
          <td style="text-align:right;color:var(--brand-primary);">{{ $payment->formattedAmount() }}</td>
        </tr>
      </tbody>
    </table>

    <div class="receipt-footer-verify">
      <div style="flex:1;min-width:220px;">
        <div class="r-label" style="color:var(--brand-primary);">QR Receipt Verification</div>
        <p style="font-size:0.84rem;color:#334155;line-height:1.5;margin-bottom:6px;">
          Scan this QR code with any smartphone camera to verify the authenticity of this receipt online:
        </p>
        <a href="{{ $verifyUrl }}" target="_blank" rel="noopener" style="font-family:ui-monospace,monospace;font-size:0.78rem;color:var(--brand-primary-light);word-break:break-all;font-weight:600;">
          {{ $verifyUrl }}
        </a>
      </div>

      <div class="qr-box" aria-label="Receipt verification QR code">
        {!! $qrSvg !!}
      </div>
    </div>

    <div class="receipt-signoff">
      <span>Generated electronically by {{ $siteSettings['site_name'] ?? 'FESCON 2027' }} Portal &middot; No signature required.</span>
      <span>Enquiries: {{ $siteSettings['contact_email'] ?? 'fescon@mau.edu.ng' }}</span>
    </div>
  </div>
</div>
@endsection
