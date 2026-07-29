<?php

namespace App\Models;

use App\Enums\TenantGender;
use App\Enums\TenantStatus;
use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'user_id',
        'landlord_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'citizenship_number',
        'date_of_birth',
        'gender',
        'occupation',
        'company',
        'permanent_address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'profile_photo',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'gender' => TenantGender::class,
            'status' => TenantStatus::class,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('tenants')
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $event): string => match ($event) {
                'created' => 'Created Tenant',
                'updated' => 'Updated Tenant',
                'deleted' => 'Deleted Tenant',
                'restored' => 'Restored Tenant',
                default => ucfirst($event).' Tenant',
            });
    }

    protected static function booted(): void
    {
        static::creating(function (Tenant $tenant): void {
            $tenant->status ??= TenantStatus::Active;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function scopeOwnedBy(Builder $query, User|int $landlord): Builder
    {
        $landlordId = $landlord instanceof User ? $landlord->getKey() : $landlord;

        return $query->where('landlord_id', $landlordId);
    }

    public function scopeAccessibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->ownedBy($user);
    }

    public function isOwnedBy(User $user): bool
    {
        return (int) $this->landlord_id === (int) $user->getKey();
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
