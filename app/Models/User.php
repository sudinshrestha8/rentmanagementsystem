<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'profile_image',
        'role',
        'email_verified_at',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isLandlord(): bool
    {
        return $this->role === UserRole::Landlord;
    }

    public function isTenant(): bool
    {
        return $this->role === UserRole::Tenant;
    }

    public function canManageProperties(): bool
    {
        return $this->isLandlord() || $this->isAdmin();
    }

    /**
     * Keep the single "name" field (used by Breeze registration) in sync with
     * the schema's required first_name / last_name columns. This lets Breeze's
     * default auth controllers work unchanged against the existing users table.
     */
    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            $name = trim((string) $user->name);

            if ($name !== '' && (empty($user->first_name) || empty($user->last_name))) {
                $parts = preg_split('/\s+/', $name, 2);
                $user->first_name = $user->first_name ?: ($parts[0] ?? $name);
                $user->last_name = $user->last_name ?: ($parts[1] ?? '');
            }

            // If only first/last were provided, build a display name.
            if (empty($user->name)) {
                $user->name = trim(($user->first_name ?? '').' '.($user->last_name ?? '')) ?: null;
            }

            // last_name is NOT NULL in the schema, so never leave it null.
            if ($user->last_name === null) {
                $user->last_name = '';
            }
        });
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'landlord_id');
    }

    public function tenant(): HasOne
    {
        return $this->hasOne(Tenant::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function assignedMaintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class, 'assigned_to');
    }

    public function createdExpenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'created_by');
    }

    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    public function createdLeaseExtensions(): HasMany
    {
        return $this->hasMany(LeaseExtension::class, 'created_by');
    }
}
