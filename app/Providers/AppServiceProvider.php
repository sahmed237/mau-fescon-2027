<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $settings = Setting::allCached();

        // Dynamically apply SMTP settings stored in database
        if (! empty($settings)) {
            if (! empty($settings['mail_mailer'])) {
                Config::set('mail.default', $settings['mail_mailer']);
            }
            if (! empty($settings['mail_host'])) {
                Config::set('mail.mailers.smtp.host', $settings['mail_host']);
            }
            if (! empty($settings['mail_port'])) {
                Config::set('mail.mailers.smtp.port', (int) $settings['mail_port']);
            }
            if (array_key_exists('mail_username', $settings) && $settings['mail_username'] !== '') {
                Config::set('mail.mailers.smtp.username', $settings['mail_username']);
            }
            if (array_key_exists('mail_password', $settings) && $settings['mail_password'] !== '') {
                Config::set('mail.mailers.smtp.password', $settings['mail_password']);
            }
            if (array_key_exists('mail_encryption', $settings)) {
                $scheme = $settings['mail_encryption'] === 'ssl' ? 'smtps' : 'smtp';
                Config::set('mail.mailers.smtp.scheme', $scheme);
            }
            // Force IPv4 outbound socket (avoids 20s+ hangs on broken IPv6 routes) and cap timeout below PHP's 30s limit
            Config::set('mail.mailers.smtp.source_ip', '0.0.0.0');
            Config::set('mail.mailers.smtp.timeout', 15);
            if (! empty($settings['mail_from_address'])) {
                Config::set('mail.from.address', $settings['mail_from_address']);
            }
            if (! empty($settings['mail_from_name'])) {
                Config::set('mail.from.name', $settings['mail_from_name']);
            }
        }

        View::share('siteSettings', array_merge([
            'site_name' => 'FESCON 2027',
            'conference_title' => 'Environmental Sustainability, Security and Development',
            'conference_subtitle' => 'Pathways to Resilient Communities and Sustainable Futures',
            'institution_name' => 'Faculty of Environmental Sciences · Modibbo Adama University, Yola, Nigeria',
            'conference_dates' => '5 – 8 May 2027',
            'conference_venue' => 'Modibbo Adama University, Yola, Adamawa State, Nigeria',
            'contact_email' => 'fescon@mau.edu.ng',
            'theme_primary' => '#0a3125',
            'theme_primary_light' => '#15803d',
            'theme_accent' => '#e5a00d',
            'theme_navy' => '#0b1324',
            'bank_name' => 'First Bank Nigeria Plc.',
            'bank_account_name' => 'MAU ENVIRONMENTAL CONFERENCE',
            'bank_account_number' => '5601234567',
        ], $settings));
    }
}
