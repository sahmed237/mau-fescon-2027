<?php

use App\Models\EmailTemplate;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('abstract_review_logs', function (Blueprint $table) {
            $table->unsignedInteger('version_number')->nullable()->after('action');
            $table->string('snapshot_title')->nullable()->after('notes');
            $table->string('snapshot_sub_theme')->nullable()->after('snapshot_title');
            $table->text('snapshot_abstract_text')->nullable()->after('snapshot_sub_theme');
            $table->string('snapshot_keywords')->nullable()->after('snapshot_abstract_text');
            $table->string('snapshot_file_path')->nullable()->after('snapshot_keywords');
            $table->string('snapshot_filename')->nullable()->after('snapshot_file_path');
        });

        // Seed default Admin/Reviewer notification settings
        $defaults = [
            ['notifications', 'notify_admin_user_ids', '[]', false],
            ['notifications', 'notify_contact_email', '0', false],
            ['notifications', 'notify_on_abstract_submitted', '1', false],
            ['notifications', 'notify_on_abstract_resubmitted', '1', false],
            ['notifications', 'notify_on_payment_received', '1', false],
        ];
        foreach ($defaults as [$group, $key, $value, $isSecret]) {
            Setting::firstOrCreate(['key' => $key], ['group' => $group, 'value' => $value, 'is_secret' => $isSecret]);
        }

        // Seed editable Admin/Reviewer Email Templates
        $templates = [
            [
                'slug' => 'admin_abstract_submitted',
                'name' => 'Admin Alert: New Abstract Submitted',
                'subject' => '[Action Required] New Abstract Submitted ({{reference_code}})',
                'available_variables' => ['author_name', 'author_email', 'reference_code', 'title', 'sub_theme', 'review_url', 'conference_name'],
                'body' => "<p>Hello Reviewer / Administrator,</p>\n<p>A new abstract has been submitted to <strong>{{conference_name}}</strong> and is awaiting editorial review.</p>\n<p><strong>Reference:</strong> {{reference_code}}<br><strong>Author:</strong> {{author_name}} ({{author_email}})<br><strong>Title:</strong> {{title}}<br><strong>Sub-Theme:</strong> {{sub_theme}}</p>\n<p><a href=\"{{review_url}}\" style=\"display:inline-block;padding:12px 24px;background:#0a3125;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;\">Review Abstract</a></p>",
            ],
            [
                'slug' => 'admin_abstract_resubmitted',
                'name' => 'Admin Alert: Abstract Resubmitted (New Version)',
                'subject' => '[Updated {{version}}] Abstract Resubmitted ({{reference_code}})',
                'available_variables' => ['author_name', 'author_email', 'reference_code', 'version', 'title', 'sub_theme', 'review_url', 'conference_name'],
                'body' => "<p>Hello Reviewer / Administrator,</p>\n<p><strong>{{author_name}}</strong> has uploaded a revised version (<strong>{{version}}</strong>) of abstract <strong>{{reference_code}}</strong>.</p>\n<p><strong>Title:</strong> {{title}}<br><strong>Sub-Theme:</strong> {{sub_theme}}</p>\n<p><a href=\"{{review_url}}\" style=\"display:inline-block;padding:12px 24px;background:#0a3125;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;\">Review Updated Version</a></p>",
            ],
            [
                'slug' => 'admin_payment_notification',
                'name' => 'Admin Alert: Payment Received / Submitted',
                'subject' => '[Payment {{status}}] {{participant_name}} — {{amount}} ({{reference}})',
                'available_variables' => ['participant_name', 'participant_email', 'reference', 'amount', 'gateway', 'status', 'payments_url', 'conference_name'],
                'body' => "<p>Hello Administrator,</p>\n<p>A conference registration payment event has been recorded for <strong>{{conference_name}}</strong>.</p>\n<p><strong>Participant:</strong> {{participant_name}} ({{participant_email}})<br><strong>Reference:</strong> {{reference}}<br><strong>Amount:</strong> {{amount}}<br><strong>Gateway:</strong> {{gateway}}<br><strong>Status:</strong> {{status}}</p>\n<p><a href=\"{{payments_url}}\" style=\"display:inline-block;padding:12px 24px;background:#0a3125;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;\">View in Admin Payments</a></p>",
            ],
        ];

        foreach ($templates as $tpl) {
            EmailTemplate::firstOrCreate(['slug' => $tpl['slug']], $tpl);
        }

        Setting::clearCache();
    }

    public function down(): void
    {
        Schema::table('abstract_review_logs', function (Blueprint $table) {
            $table->dropColumn([
                'version_number',
                'snapshot_title',
                'snapshot_sub_theme',
                'snapshot_abstract_text',
                'snapshot_keywords',
                'snapshot_file_path',
                'snapshot_filename',
            ]);
        });
    }
};
