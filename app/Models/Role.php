<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const ALL_PERMISSIONS = [
        'access_admin' => 'Access Admin Dashboard',
        'review_abstracts' => 'Review & Approve Abstracts',
        'manage_payments' => 'View & Verify Payments',
        'manage_users' => 'Manage Users',
        'manage_roles' => 'Manage Roles & Permissions',
        'manage_settings' => 'Manage Theme, SMTP & Payment Gateways',
        'manage_email_templates' => 'Manage Email Templates',
    ];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'permissions',
    ];

    protected function casts(): array
    {
        return [
            'permissions' => 'array',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->slug === 'admin') {
            return true;
        }

        return in_array($permission, $this->permissions ?? [], true);
    }
}
