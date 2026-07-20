<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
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
        ];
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

    public function properties()
    {
        return $this->hasMany(Property::class, 'landlord_id');
    }

    public function tenant()
    {
        return $this->hasOne(Tenant::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function assignedMaintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'assigned_to');
    }

    public function createdExpenses()
    {
        return $this->hasMany(Expense::class, 'created_by');
    }

    public function uploadedDocuments()
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    public function createdLeaseExtensions()
    {
        return $this->hasMany(LeaseExtension::class, 'created_by');
    }
}
