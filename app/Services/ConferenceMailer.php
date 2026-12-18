<?php

namespace App\Services;

use App\Mail\TemplateMailable;
use App\Models\EmailTemplate;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ConferenceMailer
{
    public static function sendTemplate(string $slug, User|string $recipient, array $variables = []): bool
    {
        $template = EmailTemplate::where('slug', $slug)->first();

        if (! $template || ! $template->is_active) {
            return false;
        }

        $conferenceName = Setting::getValue('conference_title', 'Environmental Sustainability, Security and Development');
        $primaryColor = Setting::getValue('theme_primary', '#0a3125');
        $accentColor = Setting::getValue('theme_accent', '#e5a00d');

        $mergedVars = array_merge([
            'conference_name' => $conferenceName,
            'dashboard_url' => route('participant.dashboard'),
            'payment_url' => route('participant.payments.index'),
        ], $variables);

        $rendered = $template->render($mergedVars);
        $toEmail = $recipient instanceof User ? $recipient->email : $recipient;

        try {
            Mail::to($toEmail)->send(new TemplateMailable(
                emailSubject: $rendered['subject'],
                htmlBody: $rendered['body'],
                conferenceName: Setting::getValue('site_name', 'FESCON 2027'),
                primaryColor: $primaryColor,
                accentColor: $accentColor,
            ));

            return true;
        } catch (\Throwable $e) {
            Log::warning("ConferenceMailer failed for template [{$slug}] to [{$toEmail}]: " . $e->getMessage());

            return false;
        }
    }
}
