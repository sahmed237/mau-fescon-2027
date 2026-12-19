<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbstractReviewLog extends Model
{
    protected $fillable = [
        'abstract_submission_id',
        'user_id',
        'action',
        'version_number',
        'previous_status',
        'new_status',
        'notes',
        'snapshot_title',
        'snapshot_sub_theme',
        'snapshot_abstract_text',
        'snapshot_keywords',
        'snapshot_file_path',
        'snapshot_filename',
        'email_sent',
    ];

    protected function casts(): array
    {
        return [
            'email_sent' => 'boolean',
            'version_number' => 'integer',
        ];
    }

    public function abstractSubmission(): BelongsTo
    {
        return $this->belongsTo(AbstractSubmission::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            'submitted' => 'Abstract Submitted',
            'resubmitted' => 'Author Resubmitted',
            'approved' => 'Approved',
            'revision_requested' => 'Revision Requested',
            'rejected' => 'Rejected',
            'pending' => 'Set to Pending',
            default => ucfirst(str_replace('_', ' ', $this->action)),
        };
    }

    public function hasSnapshot(): bool
    {
        return ! empty($this->snapshot_title) || ! empty($this->snapshot_abstract_text) || ! empty($this->snapshot_file_path);
    }
}
