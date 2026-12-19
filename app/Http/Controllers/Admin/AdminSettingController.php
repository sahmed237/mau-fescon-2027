<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TemplateMailable;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allCached();
        $adminStaff = User::with('role')
            ->whereHas('role', fn ($r) => $r->where('slug', '!=', 'participant'))
            ->orderBy('name')
            ->get();

        $selectedNotifyIds = json_decode((string) ($settings['notify_admin_user_ids'] ?? '[]'), true);
        if (! is_array($selectedNotifyIds)) {
            $selectedNotifyIds = [];
        }

        return view('admin.settings.index', [
            'settings' => $settings,
            'adminStaff' => $adminStaff,
            'selectedNotifyIds' => array_map('intval', $selectedNotifyIds),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $section = $request->input('section', 'general');

        if ($section === 'general') {
            $data = $request->validate([
                'site_name' => ['required', 'string', 'max:100'],
                'conference_title' => ['required', 'string', 'max:255'],
                'conference_subtitle' => ['required', 'string', 'max:255'],
                'institution_name' => ['required', 'string', 'max:255'],
                'conference_dates' => ['required', 'string', 'max:100'],
                'conference_venue' => ['required', 'string', 'max:255'],
                'contact_email' => ['required', 'email'],
                'theme_primary' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
                'theme_primary_light' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
                'theme_accent' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
                'theme_navy' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            ]);

            foreach ($data as $key => $value) {
                $group = str_starts_with($key, 'theme_') ? 'theme' : 'general';
                Setting::setValue($key, $value, $group);
            }
            Setting::setValue('require_approval_for_payment', $request->boolean('require_approval_for_payment'), 'general');

            return back()->with('success', 'General & Theme settings saved.');
        }

        if ($section === 'smtp') {
            $data = $request->validate([
                'mail_mailer' => ['required', 'in:smtp,log'],
                'mail_host' => ['nullable', 'string', 'max:150'],
                'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
                'mail_username' => ['nullable', 'string', 'max:150'],
                'mail_password' => ['nullable', 'string', 'max:200'],
                'mail_encryption' => ['nullable', 'in:tls,ssl,'],
                'mail_from_address' => ['required', 'email'],
                'mail_from_name' => ['required', 'string', 'max:150'],
            ]);

            foreach ($data as $key => $value) {
                if ($key === 'mail_password' && ($value === null || $value === '')) {
                    continue; // keep existing password if left blank
                }
                Setting::setValue($key, $value ?? '', 'smtp', $key === 'mail_password');
            }

            return back()->with('success', 'SMTP mail settings saved.');
        }

        if ($section === 'zainpay') {
            $request->validate([
                'zainpay_mode' => ['required', 'in:sandbox,live'],
                'zainpay_private_key' => ['nullable', 'string', 'max:4096'],
                'zainpay_secret_key' => ['nullable', 'string', 'max:4096'],
                'zainpay_inline_key' => ['nullable', 'string', 'max:4096'],
                'zainpay_zainbox_code' => ['nullable', 'string', 'max:255'],
            ]);

            Setting::setValue('zainpay_enabled', $request->boolean('zainpay_enabled'), 'zainpay');
            Setting::setValue('zainpay_mode', $request->input('zainpay_mode'), 'zainpay');
            if ($request->filled('zainpay_private_key')) {
                Setting::setValue('zainpay_private_key', $request->input('zainpay_private_key'), 'zainpay', true);
            }
            if ($request->filled('zainpay_secret_key')) {
                Setting::setValue('zainpay_secret_key', $request->input('zainpay_secret_key'), 'zainpay', true);
            }
            Setting::setValue('zainpay_inline_key', $request->input('zainpay_inline_key', ''), 'zainpay');
            Setting::setValue('zainpay_zainbox_code', $request->input('zainpay_zainbox_code', ''), 'zainpay');

            return back()->with('success', 'ZainPay settings saved.');
        }

        if ($section === 'paystack') {
            $request->validate([
                'paystack_mode' => ['required', 'in:test,live'],
                'paystack_public_key' => ['nullable', 'string', 'max:512'],
                'paystack_secret_key' => ['nullable', 'string', 'max:512'],
            ]);

            Setting::setValue('paystack_enabled', $request->boolean('paystack_enabled'), 'paystack');
            Setting::setValue('paystack_mode', $request->input('paystack_mode'), 'paystack');
            Setting::setValue('paystack_public_key', $request->input('paystack_public_key', ''), 'paystack');
            if ($request->filled('paystack_secret_key')) {
                Setting::setValue('paystack_secret_key', $request->input('paystack_secret_key'), 'paystack', true);
            }

            return back()->with('success', 'Paystack settings saved.');
        }

        if ($section === 'bank') {
            $request->validate([
                'bank_name' => ['required', 'string', 'max:150'],
                'bank_account_name' => ['required', 'string', 'max:150'],
                'bank_account_number' => ['required', 'string', 'max:60'],
            ]);

            Setting::setValue('bank_transfer_enabled', $request->boolean('bank_transfer_enabled'), 'bank');
            Setting::setValue('bank_name', $request->input('bank_name'), 'bank');
            Setting::setValue('bank_account_name', $request->input('bank_account_name'), 'bank');
            Setting::setValue('bank_account_number', $request->input('bank_account_number'), 'bank');

            return back()->with('success', 'Bank transfer settings saved.');
        }

        if ($section === 'notifications') {
            $validated = $request->validate([
                'notify_admin_user_ids' => ['nullable', 'array'],
                'notify_admin_user_ids.*' => ['integer', 'exists:users,id'],
            ]);

            $ids = array_values(array_unique(array_map('intval', $validated['notify_admin_user_ids'] ?? [])));

            Setting::setValue('notify_admin_user_ids', json_encode($ids), 'notifications');
            Setting::setValue('notify_contact_email', $request->boolean('notify_contact_email'), 'notifications');
            Setting::setValue('notify_on_abstract_submitted', $request->boolean('notify_on_abstract_submitted'), 'notifications');
            Setting::setValue('notify_on_abstract_resubmitted', $request->boolean('notify_on_abstract_resubmitted'), 'notifications');
            Setting::setValue('notify_on_payment_received', $request->boolean('notify_on_payment_received'), 'notifications');

            return back()->with('success', 'Admin & reviewer notification preferences saved.');
        }

        return back();
    }

    public function sendTestEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'test_email' => ['required', 'email'],
        ]);

        try {
            Mail::purge('smtp');
            Mail::to($request->input('test_email'))->send(new TemplateMailable(
                emailSubject: 'SMTP Test Email — ' . Setting::getValue('site_name', 'FESCON 2027'),
                htmlBody: '<p>Hello,</p><p>This is a test email confirming your SMTP configuration is working properly.</p><p><strong>Mailer:</strong> ' . e(Setting::getValue('mail_mailer', 'log')) . '</p>',
                conferenceName: Setting::getValue('site_name', 'FESCON 2027'),
                primaryColor: Setting::getValue('theme_primary', '#0a3125'),
                accentColor: Setting::getValue('theme_accent', '#e5a00d'),
            ));

            return back()->with('success', 'Test email dispatched to ' . $request->input('test_email') . ' (if Mailer is set to "log", check storage/logs/laravel.log).');
        } catch (\Throwable $e) {
            return back()->with('error', 'SMTP Test Failed: ' . $e->getMessage());
        }
    }
}
