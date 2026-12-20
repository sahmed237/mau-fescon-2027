<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AbstractSubmission extends Model
{
    public const SUB_THEMES = [
        'Sub-Theme 1: Sustainable Architecture, Building and Resilient Built Environments',
        'Sub-Theme 2: Geospatial Intelligence, Surveying and Digital Technologies for Sustainable Development',
        'Sub-Theme 3: Sustainable Urban and Regional Planning, Smart Cities and Inclusive Development',
        'Sub-Theme 4: Climate Change, Environmental Security and Disaster Risk Reduction',
        'Sub-Theme 5: Nature-Based Solutions, Environmental Resources and Ecosystem Resilience',
        'Sub-Theme 6: Sustainable Industrial Design, Materials Innovation and Environmental Solutions',
        'Sub-Theme 7: Multidisciplinary Innovations for Sustainable Development',
    ];

    public const STATUSES = [
        'pending' => 'Pending Review',
        'approved' => 'Approved',
        'revision_requested' => 'Revision Requested',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'user_id',
        'reference_code',
        'title',
        'sub_theme',
        'co_authors',
        'affiliation',
        'abstract_text',
        'keywords',
        'word_count',
        'file_path',
        'original_filename',
        'status',
        'reviewer_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function reviewLogs(): HasMany
    {
        return $this->hasMany(AbstractReviewLog::class)->latest();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function paidPayment(): ?Payment
    {
        return $this->payments->firstWhere('status', 'paid');
    }

    public function isPaid(): bool
    {
        return (bool) $this->paidPayment();
    }

    public function hasAwaitingVerificationPayment(): bool
    {
        return $this->payments->contains('status', 'awaiting_verification');
    }
}
