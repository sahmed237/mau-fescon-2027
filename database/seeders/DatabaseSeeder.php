<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Administrator',
                'description' => 'Full access to conference administration, settings, users, roles, and payments.',
                'permissions' => array_keys(Role::ALL_PERMISSIONS),
            ]
        );

        $reviewerRole = Role::updateOrCreate(
            ['slug' => 'reviewer'],
            [
                'name' => 'Reviewer',
                'description' => 'Can access admin dashboard and review/approve submitted abstracts.',
                'permissions' => ['access_admin', 'review_abstracts'],
            ]
        );

        $participantRole = Role::updateOrCreate(
            ['slug' => 'participant'],
            [
                'name' => 'Participant',
                'description' => 'Conference participant who can submit abstracts and pay registration fees.',
                'permissions' => [],
            ]
        );

        // 2. Default Users
        User::updateOrCreate(
            ['email' => 'admin@mau.edu.ng'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Prof. N. A. Udeani (Admin)',
                'phone' => '08034463044',
                'affiliation' => 'Faculty of Environmental Sciences, Modibbo Adama University, Yola',
                'participant_category' => 'local',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'reviewer@mau.edu.ng'],
            [
                'role_id' => $reviewerRole->id,
                'name' => 'Conference Reviewer',
                'phone' => '08036310993',
                'affiliation' => 'Modibbo Adama University, Yola',
                'participant_category' => 'local',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'participant@mau.edu.ng'],
            [
                'role_id' => $participantRole->id,
                'name' => 'Dr. Amina Bello',
                'phone' => '08034608998',
                'affiliation' => 'Department of Urban & Regional Planning, MAU Yola',
                'participant_category' => 'local',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // 3. Default Settings
        $defaults = [
            // General
            ['general', 'site_name', 'FESCON 2027', false],
            ['general', 'conference_title', 'Environmental Sustainability, Security and Development', false],
            ['general', 'conference_subtitle', 'Pathways to Resilient Communities and Sustainable Futures', false],
            ['general', 'institution_name', 'Faculty of Environmental Sciences · Modibbo Adama University, Yola, Nigeria', false],
            ['general', 'conference_dates', '5 – 8 May 2027', false],
            ['general', 'conference_venue', 'Modibbo Adama University, Yola, Adamawa State, Nigeria', false],
            ['general', 'contact_email', 'fescon@mau.edu.ng', false],
            ['general', 'require_approval_for_payment', '0', false],

            // Theme Colors
            ['theme', 'theme_primary', '#0a3125', false],
            ['theme', 'theme_primary_light', '#15803d', false],
            ['theme', 'theme_accent', '#e5a00d', false],
            ['theme', 'theme_navy', '#0b1324', false],

            // SMTP Settings
            ['smtp', 'mail_mailer', 'log', false],
            ['smtp', 'mail_host', 'smtp.mailtrap.io', false],
            ['smtp', 'mail_port', '587', false],
            ['smtp', 'mail_username', '', false],
            ['smtp', 'mail_password', '', true],
            ['smtp', 'mail_encryption', 'tls', false],
            ['smtp', 'mail_from_address', 'fescon@mau.edu.ng', false],
            ['smtp', 'mail_from_name', 'MAU FES Conference 2027', false],

            // Paystack Gateway
            ['paystack', 'paystack_enabled', '1', false],
            ['paystack', 'paystack_mode', 'test', false],
            ['paystack', 'paystack_public_key', '', false],
            ['paystack', 'paystack_secret_key', '', true],

            // ZainPay Gateway
            ['zainpay', 'zainpay_enabled', '1', false],
            ['zainpay', 'zainpay_mode', 'sandbox', false],
            ['zainpay', 'zainpay_public_key', '', false],
            ['zainpay', 'zainpay_secret_key', '', true],
            ['zainpay', 'zainpay_zainbox_code', '', false],

            // Bank Transfer (from official flier)
            ['bank', 'bank_transfer_enabled', '1', false],
            ['bank', 'bank_name', 'First Bank Nigeria Plc.', false],
            ['bank', 'bank_account_name', 'MAU ENVIRONMENTAL CONFERENCE', false],
            ['bank', 'bank_account_number', '5601234567', false],
        ];

        foreach ($defaults as [$group, $key, $value, $isSecret]) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['group' => $group, 'value' => $value, 'is_secret' => $isSecret]
            );
        }

        // 4. Editable Email Templates
        $templates = [
            [
                'slug' => 'email_verification',
                'name' => 'Email Verification',
                'subject' => 'Verify Your Email — {{conference_name}}',
                'available_variables' => ['name', 'verification_url', 'conference_name'],
                'body' => "<p>Dear {{name}},</p>\n<p>Thank you for registering for the <strong>{{conference_name}}</strong> at Modibbo Adama University, Yola.</p>\n<p>Please verify your email address by clicking the button below so you can submit your abstract and complete your registration:</p>\n<p><a href=\"{{verification_url}}\" style=\"display:inline-block;padding:12px 24px;background:#0a3125;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;\">Verify Email Address</a></p>\n<p>If you did not create an account, no further action is required.</p>",
            ],
            [
                'slug' => 'registration_confirmation',
                'name' => 'Registration Confirmation',
                'subject' => 'Welcome to {{conference_name}} — Registration Confirmed',
                'available_variables' => ['name', 'email', 'category', 'dashboard_url', 'conference_name'],
                'body' => "<p>Dear {{name}},</p>\n<p>Your email address has been verified and your registration for <strong>{{conference_name}}</strong> (5 – 8 May 2027) is now active.</p>\n<p><strong>Participant Category:</strong> {{category}}<br><strong>Registered Email:</strong> {{email}}</p>\n<p>You can now sign in to your participant dashboard to submit your abstract and manage your registration payment.</p>\n<p><a href=\"{{dashboard_url}}\" style=\"display:inline-block;padding:12px 24px;background:#0a3125;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;\">Go to Dashboard</a></p>",
            ],
            [
                'slug' => 'abstract_submitted',
                'name' => 'Abstract Submission Confirmation',
                'subject' => 'Abstract Received [{{reference_code}}] — {{conference_name}}',
                'available_variables' => ['name', 'reference_code', 'title', 'sub_theme', 'dashboard_url', 'conference_name'],
                'body' => "<p>Dear {{name}},</p>\n<p>We have received your abstract submission for <strong>{{conference_name}}</strong>.</p>\n<p><strong>Reference Code:</strong> {{reference_code}}<br><strong>Paper Title:</strong> {{title}}<br><strong>Sub-Theme:</strong> {{sub_theme}}</p>\n<p>Our review committee will evaluate your submission and notify you of the outcome via email. You can track your review status at any time on your dashboard.</p>\n<p><a href=\"{{dashboard_url}}\" style=\"display:inline-block;padding:12px 24px;background:#0a3125;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;\">View Submission Status</a></p>",
            ],
            [
                'slug' => 'abstract_approved',
                'name' => 'Abstract Approval Notification',
                'subject' => 'Congratulations! Abstract Approved [{{reference_code}}]',
                'available_variables' => ['name', 'reference_code', 'title', 'reviewer_notes', 'payment_url', 'conference_name'],
                'body' => "<p>Dear {{name}},</p>\n<p>We are pleased to inform you that your abstract <strong>\"{{title}}\"</strong> (Ref: <strong>{{reference_code}}</strong>) has been <strong>APPROVED</strong> for presentation at <strong>{{conference_name}}</strong>.</p>\n<p><strong>Reviewer Notes:</strong><br>{{reviewer_notes}}</p>\n<p>Please proceed to your dashboard to complete your conference registration payment via Paystack, ZainPay, or Bank Transfer.</p>\n<p><a href=\"{{payment_url}}\" style=\"display:inline-block;padding:12px 24px;background:#e5a00d;color:#0b1324;text-decoration:none;border-radius:6px;font-weight:bold;\">Proceed to Payment</a></p>",
            ],
            [
                'slug' => 'abstract_revision',
                'name' => 'Abstract Revision Requested',
                'subject' => 'Revision Requested for Abstract [{{reference_code}}]',
                'available_variables' => ['name', 'reference_code', 'title', 'reviewer_notes', 'dashboard_url', 'conference_name'],
                'body' => "<p>Dear {{name}},</p>\n<p>Our editorial committee has reviewed your abstract <strong>\"{{title}}\"</strong> (Ref: <strong>{{reference_code}}</strong>) and requested minor revisions before final approval.</p>\n<p><strong>Reviewer Feedback:</strong><br>{{reviewer_notes}}</p>\n<p>Please log in to your dashboard to update and resubmit your abstract.</p>\n<p><a href=\"{{dashboard_url}}\" style=\"display:inline-block;padding:12px 24px;background:#0a3125;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;\">Update Abstract</a></p>",
            ],
            [
                'slug' => 'abstract_rejected',
                'name' => 'Abstract Decision Notification',
                'subject' => 'Update on Abstract Submission [{{reference_code}}]',
                'available_variables' => ['name', 'reference_code', 'title', 'reviewer_notes', 'conference_name'],
                'body' => "<p>Dear {{name}},</p>\n<p>Thank you for submitting your abstract <strong>\"{{title}}\"</strong> (Ref: <strong>{{reference_code}}</strong>) to <strong>{{conference_name}}</strong>.</p>\n<p>After careful review, we regret to inform you that the abstract was not selected for this edition.</p>\n<p><strong>Reviewer Notes:</strong><br>{{reviewer_notes}}</p>\n<p>You are still warmly welcome to attend the conference as a participant.</p>",
            ],
            [
                'slug' => 'payment_confirmation',
                'name' => 'Payment Confirmation & Receipt',
                'subject' => 'Payment Confirmed [{{reference}}] — {{conference_name}}',
                'available_variables' => ['name', 'reference', 'amount', 'gateway', 'paid_at', 'dashboard_url', 'conference_name'],
                'body' => "<p>Dear {{name}},</p>\n<p>Thank you! Your registration payment for <strong>{{conference_name}}</strong> has been confirmed.</p>\n<p><strong>Receipt Reference:</strong> {{reference}}<br><strong>Amount Paid:</strong> {{amount}}<br><strong>Payment Method:</strong> {{gateway}}<br><strong>Date Confirmed:</strong> {{paid_at}}</p>\n<p>We look forward to welcoming you to Modibbo Adama University, Yola from 5 – 8 May 2027.</p>\n<p><a href=\"{{dashboard_url}}\" style=\"display:inline-block;padding:12px 24px;background:#0a3125;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;\">View Receipt in Dashboard</a></p>",
            ],
        ];

        foreach ($templates as $tpl) {
            EmailTemplate::updateOrCreate(
                ['slug' => $tpl['slug']],
                $tpl
            );
        }

        Setting::clearCache();
    }
}
