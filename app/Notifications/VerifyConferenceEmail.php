<?php

namespace App\Notifications;

use App\Models\EmailTemplate;
use App\Models\Setting;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyConferenceEmail extends VerifyEmail
{
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $conferenceName = Setting::getValue('conference_title', 'MAU FES International Conference 2027');
        $siteName = Setting::getValue('site_name', 'FESCON 2027');
        $primaryColor = Setting::getValue('theme_primary', '#0a3125');
        $accentColor = Setting::getValue('theme_accent', '#e5a00d');

        $template = EmailTemplate::where('slug', 'email_verification')->where('is_active', true)->first();

        if ($template) {
            $rendered = $template->render([
                'name' => $notifiable->name,
                'verification_url' => $verificationUrl,
                'conference_name' => $conferenceName,
            ]);

            return (new MailMessage)
                ->subject($rendered['subject'])
                ->view('emails.layout', [
                    'emailSubject' => $rendered['subject'],
                    'htmlBody' => $rendered['body'],
                    'conferenceName' => $siteName,
                    'primaryColor' => $primaryColor,
                    'accentColor' => $accentColor,
                ]);
        }

        return (new MailMessage)
            ->subject("Verify Your Email — {$siteName}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Please click the button below to verify your email address for {$conferenceName}.")
            ->action('Verify Email Address', $verificationUrl);
    }
}
