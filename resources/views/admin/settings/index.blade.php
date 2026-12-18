@extends('layouts.admin')
@section('title', 'Settings')

@section('content')
<div class="page-header">
  <div>
    <h1>Conference Settings</h1>
    <p>Configure general details, theme colors, SMTP email delivery, and Paystack / ZainPay payment gateways.</p>
  </div>
</div>

<!-- 1. General & Theme Colors -->
<div class="card">
  <h2 class="card-title">General &amp; Theme Colors</h2>
  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    <input type="hidden" name="section" value="general" />

    <div class="grid-2">
      <div class="form-group">
        <label>Site Short Name</label>
        <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'FESCON 2027' }}" class="form-control" required />
      </div>
      <div class="form-group">
        <label>Contact Email</label>
        <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'fescon@mau.edu.ng' }}" class="form-control" required />
      </div>
    </div>

    <div class="form-group">
      <label>Conference Title</label>
      <input type="text" name="conference_title" value="{{ $settings['conference_title'] ?? '' }}" class="form-control" required />
    </div>

    <div class="form-group">
      <label>Conference Subtitle</label>
      <input type="text" name="conference_subtitle" value="{{ $settings['conference_subtitle'] ?? '' }}" class="form-control" required />
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label>Institution Name</label>
        <input type="text" name="institution_name" value="{{ $settings['institution_name'] ?? '' }}" class="form-control" required />
      </div>
      <div class="form-group">
        <label>Conference Dates</label>
        <input type="text" name="conference_dates" value="{{ $settings['conference_dates'] ?? '5 – 8 May 2027' }}" class="form-control" required />
      </div>
      <div class="form-group">
        <label>Venue</label>
        <input type="text" name="conference_venue" value="{{ $settings['conference_venue'] ?? '' }}" class="form-control" required />
      </div>
    </div>

    <h3 style="font-size:0.95rem;margin:18px 0 12px;color:var(--brand-navy);">Theme Colors (Applied Live Across Site &amp; Emails)</h3>
    <div class="grid-2" style="grid-template-columns:repeat(4,minmax(0,1fr));">
      <div class="form-group">
        <label>Primary Brand Color</label>
        <div class="color-input-row">
          <input type="color" value="{{ $settings['theme_primary'] ?? '#0a3125' }}" oninput="this.nextElementSibling.value=this.value" />
          <input type="text" name="theme_primary" value="{{ $settings['theme_primary'] ?? '#0a3125' }}" class="form-control" required />
        </div>
      </div>
      <div class="form-group">
        <label>Secondary / Light Green</label>
        <div class="color-input-row">
          <input type="color" value="{{ $settings['theme_primary_light'] ?? '#15803d' }}" oninput="this.nextElementSibling.value=this.value" />
          <input type="text" name="theme_primary_light" value="{{ $settings['theme_primary_light'] ?? '#15803d' }}" class="form-control" required />
        </div>
      </div>
      <div class="form-group">
        <label>Accent / Gold Color</label>
        <div class="color-input-row">
          <input type="color" value="{{ $settings['theme_accent'] ?? '#e5a00d' }}" oninput="this.nextElementSibling.value=this.value" />
          <input type="text" name="theme_accent" value="{{ $settings['theme_accent'] ?? '#e5a00d' }}" class="form-control" required />
        </div>
      </div>
      <div class="form-group">
        <label>Dark Navy / Sidebar</label>
        <div class="color-input-row">
          <input type="color" value="{{ $settings['theme_navy'] ?? '#0b1324' }}" oninput="this.nextElementSibling.value=this.value" />
          <input type="text" name="theme_navy" value="{{ $settings['theme_navy'] ?? '#0b1324' }}" class="form-control" required />
        </div>
      </div>
    </div>

    <div class="form-group">
      <label class="checkbox-row">
        <input type="checkbox" name="require_approval_for_payment" value="1" @checked(($settings['require_approval_for_payment'] ?? '0') === '1') />
        <span>Require an approved abstract before allowing participants to make registration payment</span>
      </label>
    </div>

    <button type="submit" class="btn btn-primary">Save General &amp; Theme Settings</button>
  </form>
</div>

<!-- 2. SMTP Settings -->
<div class="card">
  <h2 class="card-title">SMTP Email Settings</h2>
  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    <input type="hidden" name="section" value="smtp" />

    <div class="grid-3">
      <div class="form-group">
        <label>Mailer Driver</label>
        <select name="mail_mailer" class="form-control">
          <option value="log" @selected(($settings['mail_mailer'] ?? 'log') === 'log')>Log (Local Testing — storage/logs/laravel.log)</option>
          <option value="smtp" @selected(($settings['mail_mailer'] ?? '') === 'smtp')>SMTP (Live Email Delivery)</option>
        </select>
      </div>
      <div class="form-group">
        <label>SMTP Host</label>
        <input type="text" name="mail_host" value="{{ $settings['mail_host'] ?? '' }}" class="form-control" placeholder="smtp.gmail.com" />
      </div>
      <div class="form-group">
        <label>SMTP Port</label>
        <input type="number" name="mail_port" value="{{ $settings['mail_port'] ?? '587' }}" class="form-control" placeholder="587" />
      </div>
      <div class="form-group">
        <label>SMTP Username</label>
        <input type="text" name="mail_username" value="{{ $settings['mail_username'] ?? '' }}" class="form-control" />
      </div>
      <div class="form-group">
        <label>SMTP Password</label>
        <input type="password" name="mail_password" class="form-control" placeholder="{{ !empty($settings['mail_password']) ? '•••••••• (saved — leave blank to keep)' : 'Enter SMTP password' }}" />
      </div>
      <div class="form-group">
        <label>Encryption</label>
        <select name="mail_encryption" class="form-control">
          <option value="tls" @selected(($settings['mail_encryption'] ?? 'tls') === 'tls')>STARTTLS / TLS (Port 587)</option>
          <option value="ssl" @selected(($settings['mail_encryption'] ?? '') === 'ssl')>SSL / Implicit TLS (Port 465)</option>
          <option value="" @selected(($settings['mail_encryption'] ?? '') === '')>None (Port 25)</option>
        </select>
      </div>
      <div class="form-group">
        <label>From Email Address</label>
        <input type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? 'fescon@mau.edu.ng' }}" class="form-control" required />
      </div>
      <div class="form-group">
        <label>From Name</label>
        <input type="text" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? 'MAU FES Conference 2027' }}" class="form-control" required />
      </div>
    </div>

    <button type="submit" class="btn btn-primary">Save SMTP Settings</button>
  </form>

  <hr style="border:none;border-top:1px solid var(--border);margin:20px 0;" />

  <form method="POST" action="{{ route('admin.settings.test-email') }}" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
    @csrf
    <div class="form-group" style="margin:0;flex:1;min-width:240px;">
      <label>Send Test Email To</label>
      <input type="email" name="test_email" value="{{ auth()->user()->email }}" class="form-control" required />
    </div>
    <button type="submit" class="btn btn-outline">Send Test Email</button>
  </form>
</div>

<!-- 3. Payment Gateways: ZainPay, Paystack & Bank Transfer (Horizontal Individual Forms) -->
<div class="card">
  <h2 class="card-title">Payment Gateways</h2>
  <p style="font-size:0.88rem;color:var(--ink-500);margin:-8px 0 18px;">Configure and save each payment gateway independently.</p>

  <div class="grid-3" style="align-items:stretch;">
    <!-- 1. ZainPay -->
    <form method="POST" action="{{ route('admin.settings.update') }}" style="border:1px solid var(--border);border-radius:10px;padding:18px;background:#fafcfb;display:flex;flex-direction:column;">
      @csrf
      <input type="hidden" name="section" value="zainpay" />

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h3 style="font-size:1rem;">ZainPay</h3>
        <label class="checkbox-row" style="font-size:0.82rem;">
          <input type="checkbox" name="zainpay_enabled" value="1" @checked(($settings['zainpay_enabled'] ?? '1') === '1') />
          <span>Enabled</span>
        </label>
      </div>

      <div class="form-group">
        <label>Mode</label>
        <select name="zainpay_mode" class="form-control">
          <option value="sandbox" @selected(($settings['zainpay_mode'] ?? 'sandbox') === 'sandbox')>Sandbox</option>
          <option value="live" @selected(($settings['zainpay_mode'] ?? '') === 'live')>Live</option>
        </select>
      </div>
      <div class="form-group">
        <label>Zainbox Code</label>
        <input type="text" name="zainpay_zainbox_code" value="{{ $settings['zainpay_zainbox_code'] ?? '' }}" class="form-control" placeholder="e.g. MAU_FES_01" />
      </div>
      <div class="form-group">
        <label>Private Key (Bearer Auth Token)</label>
        <input type="password" name="zainpay_private_key" class="form-control" placeholder="{{ !empty($settings['zainpay_private_key']) ? '•••••••• (saved)' : 'Paste ZainPay Private Key' }}" />
        <div class="form-hint">Required for backend API calls &amp; verification.</div>
      </div>
      <div class="form-group">
        <label>Secret Key (Webhook Signature)</label>
        <input type="password" name="zainpay_secret_key" class="form-control" placeholder="{{ !empty($settings['zainpay_secret_key']) ? '•••••••• (saved)' : 'Paste ZainPay Secret Key' }}" />
        <div class="form-hint">Verifies incoming <code>Zainpay-Signature</code> webhooks.</div>
      </div>
      <div class="form-group">
        <label>InlineJs Key (Optional)</label>
        <input type="text" name="zainpay_inline_key" value="{{ $settings['zainpay_inline_key'] ?? '' }}" class="form-control" placeholder="Only needed for InlineJS modal" />
      </div>
      <div class="form-hint" style="word-break:break-all;margin-bottom:16px;">
        <strong>Webhook URL:</strong><br><code>{{ route('webhooks.zainpay') }}</code>
      </div>

      <button type="submit" class="btn btn-primary btn-sm" style="margin-top:auto;width:100%;">Save ZainPay</button>
    </form>

    <!-- 2. Paystack -->
    <form method="POST" action="{{ route('admin.settings.update') }}" style="border:1px solid var(--border);border-radius:10px;padding:18px;background:#fafcfb;display:flex;flex-direction:column;">
      @csrf
      <input type="hidden" name="section" value="paystack" />

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h3 style="font-size:1rem;">Paystack</h3>
        <label class="checkbox-row" style="font-size:0.82rem;">
          <input type="checkbox" name="paystack_enabled" value="1" @checked(($settings['paystack_enabled'] ?? '1') === '1') />
          <span>Enabled</span>
        </label>
      </div>

      <div class="form-group">
        <label>Mode</label>
        <select name="paystack_mode" class="form-control">
          <option value="test" @selected(($settings['paystack_mode'] ?? 'test') === 'test')>Test Mode</option>
          <option value="live" @selected(($settings['paystack_mode'] ?? '') === 'live')>Live Mode</option>
        </select>
      </div>
      <div class="form-group">
        <label>Public Key</label>
        <input type="text" name="paystack_public_key" value="{{ $settings['paystack_public_key'] ?? '' }}" class="form-control" placeholder="pk_test_..." />
      </div>
      <div class="form-group">
        <label>Secret Key</label>
        <input type="password" name="paystack_secret_key" class="form-control" placeholder="{{ !empty($settings['paystack_secret_key']) ? '•••••••• (saved)' : 'sk_test_...' }}" />
      </div>
      <div class="form-hint" style="word-break:break-all;margin-bottom:16px;">
        <strong>Webhook URL:</strong><br><code>{{ route('webhooks.paystack') }}</code>
      </div>

      <button type="submit" class="btn btn-primary btn-sm" style="margin-top:auto;width:100%;">Save Paystack</button>
    </form>

    <!-- 3. Bank Transfer -->
    <form method="POST" action="{{ route('admin.settings.update') }}" style="border:1px solid var(--border);border-radius:10px;padding:18px;background:#fafcfb;display:flex;flex-direction:column;">
      @csrf
      <input type="hidden" name="section" value="bank" />

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h3 style="font-size:1rem;">Bank Transfer</h3>
        <label class="checkbox-row" style="font-size:0.82rem;">
          <input type="checkbox" name="bank_transfer_enabled" value="1" @checked(($settings['bank_transfer_enabled'] ?? '1') === '1') />
          <span>Enabled</span>
        </label>
      </div>

      <div class="form-group">
        <label>Bank Name</label>
        <input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? 'First Bank Nigeria Plc.' }}" class="form-control" required />
      </div>
      <div class="form-group">
        <label>Account Name</label>
        <input type="text" name="bank_account_name" value="{{ $settings['bank_account_name'] ?? 'MAU ENVIRONMENTAL CONFERENCE' }}" class="form-control" required />
      </div>
      <div class="form-group">
        <label>Account Number</label>
        <input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] ?? '5601234567' }}" class="form-control" required />
      </div>

      <button type="submit" class="btn btn-primary btn-sm" style="margin-top:auto;width:100%;">Save Bank Transfer</button>
    </form>
  </div>
</div>
@endsection
