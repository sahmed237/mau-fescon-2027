<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Receipt Verification — {{ $reference }} | {{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}" />
  <style>
    :root {
      --brand-primary: {{ $siteSettings['theme_primary'] ?? '#0a3125' }};
      --brand-primary-light: {{ $siteSettings['theme_primary_light'] ?? '#15803d' }};
      --brand-accent: {{ $siteSettings['theme_accent'] ?? '#e5a00d' }};
      --brand-navy: {{ $siteSettings['theme_navy'] ?? '#0b1324' }};
    }
    body {
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px 16px;
      background: linear-gradient(155deg, #f0f5f2 0%, #e5ede8 100%);
    }
    .verify-shell {
      width: min(640px, 100%);
      background: #ffffff;
      border-radius: 18px;
      border: 1px solid var(--border);
      box-shadow: 0 22px 54px rgba(10, 49, 37, 0.12);
      overflow: hidden;
    }
    .verify-banner {
      background: var(--brand-primary);
      color: #fff;
      padding: 24px 28px;
      border-bottom: 4px solid var(--brand-accent);
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }
    .verify-status-box {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 18px 24px;
      border-bottom: 1px solid var(--border);
    }
    .verify-status-box.is-valid { background: #ecfdf5; color: #065f46; }
    .verify-status-box.is-invalid { background: #fef2f2; color: #991b1b; }
    .verify-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: grid;
      place-items: center;
      flex-shrink: 0;
      font-size: 1.25rem;
      font-weight: 800;
    }
    .is-valid .verify-icon { background: #15803d; color: #fff; }
    .is-invalid .verify-icon { background: #dc2626; color: #fff; }
    .verify-body { padding: 26px 28px; }
    .verify-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px 22px;
      margin-bottom: 20px;
    }
    .v-label {
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--ink-500);
      margin-bottom: 3px;
    }
    .v-val {
      font-size: 0.94rem;
      font-weight: 600;
      color: var(--ink-900);
    }
    @media (max-width: 560px) {
      .verify-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="verify-shell">
    <div class="verify-banner">
      <div>
        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--brand-accent);font-weight:700;">
          Modibbo Adama University, Yola &middot; Faculty of Environmental Sciences
        </div>
        <h1 style="font-size:1.3rem;margin-top:4px;color:#fff;">{{ $siteSettings['site_name'] ?? 'FESCON 2027' }} &middot; Receipt Verification</h1>
      </div>
      <a href="{{ route('home') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.14);color:#fff;">Conference Site</a>
    </div>

    <div class="verify-status-box {{ $isValid ? 'is-valid' : 'is-invalid' }}">
      <div class="verify-icon">{{ $isValid ? '✓' : '!' }}</div>
      <div>
        @if($isValid)
          <strong style="font-size:1.05rem;display:block;">Official Payment Receipt Verified</strong>
          <span style="font-size:0.86rem;">This receipt is authentic and confirmed in our conference registry.</span>
        @elseif($payment)
          <strong style="font-size:1.05rem;display:block;">Payment Not Confirmed Yet</strong>
          <span style="font-size:0.86rem;">Reference <code>{{ $reference }}</code> currently has status: <strong>{{ str_replace('_', ' ', $payment->status) }}</strong>.</span>
        @else
          <strong style="font-size:1.05rem;display:block;">Receipt Record Not Found</strong>
          <span style="font-size:0.86rem;">No conference payment matches reference <code>{{ $reference }}</code>.</span>
        @endif
      </div>
    </div>

    @if($payment)
      <div class="verify-body">
        <div class="verify-grid">
          <div>
            <div class="v-label">Receipt Reference</div>
            <div class="v-val" style="font-family:ui-monospace,monospace;">{{ $payment->reference }}</div>
          </div>
          <div>
            <div class="v-label">Amount Paid</div>
            <div class="v-val" style="font-size:1.15rem;color:var(--brand-primary-light);">{{ $payment->formattedAmount() }}</div>
          </div>
          <div>
            <div class="v-label">Participant Name</div>
            <div class="v-val">{{ $payment->user?->name }}</div>
          </div>
          <div>
            <div class="v-label">Category</div>
            <div class="v-val">{{ $payment->user?->categoryInfo()['label'] ?? ucfirst($payment->category) }}</div>
          </div>
          <div style="grid-column:1 / -1;">
            <div class="v-label">Affiliation</div>
            <div class="v-val">{{ $payment->user?->affiliation ?: '—' }}</div>
          </div>

          @if($payment->abstractSubmission)
            <div style="grid-column:1 / -1;background:var(--bg-subtle);border:1px solid var(--border);border-radius:10px;padding:12px 14px;">
              <div class="v-label">Associated Abstract ({{ $payment->abstractSubmission->reference_code }})</div>
              <div class="v-val">{{ $payment->abstractSubmission->title }}</div>
              <div style="font-size:0.8rem;color:var(--ink-500);margin-top:3px;">{{ $payment->abstractSubmission->sub_theme }}</div>
            </div>
          @endif

          <div>
            <div class="v-label">Payment Method</div>
            <div class="v-val">{{ $payment->gatewayLabel() }}</div>
          </div>
          <div>
            <div class="v-label">Date Confirmed</div>
            <div class="v-val">{{ $payment->paid_at ? $payment->paid_at->format('d M Y, h:i A') : 'Pending' }}</div>
          </div>
        </div>

        <div style="padding-top:14px;border-top:1px solid var(--border);font-size:0.8rem;color:var(--ink-500);text-align:center;">
          International Conference on {{ $siteSettings['conference_title'] ?? 'Environmental Sustainability, Security and Development' }} &middot; {{ $siteSettings['conference_dates'] ?? '5 – 8 May 2027' }}
        </div>
      </div>
    @endif
  </div>
</body>
</html>
