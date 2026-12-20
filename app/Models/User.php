<?php

namespace App\Models;

use App\Notifications\VerifyConferenceEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    public const CATEGORIES = [
        'local' => [
            'label' => 'Local Participant',
            'currency' => 'NGN',
            'symbol' => '₦',
            'amount' => 30000,
        ],
        'student' => [
            'label' => 'Student (Local)',
            'currency' => 'NGN',
            'symbol' => '₦',
            'amount' => 15000,
        ],
        'international' => [
            'label' => 'International Participant',
            'currency' => 'USD',
            'symbol' => 'US$',
            'amount' => 100,
        ],
        'accompanying' => [
            'label' => 'Accompanying Person',
            'currency' => 'NGN',
            'symbol' => '₦',
            'amount' => 20000,
        ],
    ];

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'phone',
        'affiliation',
        'participant_category',
        'is_active',
        'password',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function abstracts(): HasMany
    {
        return $this->hasMany(AbstractSubmission::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isAdmin(): bool
    {
        return $this->role?->slug === 'admin';
    }

    public function canAccessAdmin(): bool
    {
        return $this->hasPermission('access_admin');
    }

    public function hasPermission(string $permission): bool
    {
        return $this->role ? $this->role->hasPermission($permission) : false;
    }

    public static function categoryMap(bool $onlyActive = false): array
    {
        return $onlyActive ? ParticipantCategory::activeMap() : ParticipantCategory::allMap();
    }

    public function categoryInfo(): array
    {
        $map = self::categoryMap(false);

        return $map[$this->participant_category]
            ?? reset($map)
            ?? self::CATEGORIES['local'];
    }

    public function hasApprovedAbstract(): bool
    {
        return $this->abstracts()->where('status', 'approved')->exists();
    }

    public function hasPaidRegistration(): bool
    {
        return $this->payments()->where('status', 'paid')->exists();
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyConferenceEmail());
    }
}
