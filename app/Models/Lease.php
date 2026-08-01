<?php

namespace App\Models;

use App\Enums\LateFeeType;
use App\Enums\LeaseStatus;
use App\Enums\RenewalType;
use Database\Factories\LeaseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Lease extends Model
{
    /** @use HasFactory<LeaseFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'lease_number',
        'landlord_id',
        'property_id',
        'unit_id',
        'tenant_id',
        'previous_lease_id',
        'start_date',
        'end_date',
        'move_in_date',
        'move_out_date',
        'monthly_rent',
        'security_deposit',
        'payment_due_day',
        'grace_period_days',
        'late_fee_type',
        'late_fee_amount',
        'lease_status',
        'renewal_type',
        'contract_file',
        'notes',
        'signed_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'move_in_date' => 'date',
            'move_out_date' => 'date',
            'signed_at' => 'datetime',
            'monthly_rent' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'late_fee_amount' => 'decimal:2',
            'payment_due_day' => 'integer',
            'grace_period_days' => 'integer',
            'late_fee_type' => LateFeeType::class,
            'lease_status' => LeaseStatus::class,
            'renewal_type' => RenewalType::class,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('leases')
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $event): string => match ($event) {
                'created' => 'Created Lease',
                'updated' => 'Updated Lease',
                'deleted' => 'Deleted Lease',
                'restored' => 'Restored Lease',
                default => ucfirst($event).' Lease',
            });
    }

    protected static function booted(): void
    {
        static::creating(function (Lease $lease): void {
            $lease->lease_status ??= LeaseStatus::Draft;
            $lease->late_fee_type ??= LateFeeType::Fixed;
            $lease->renewal_type ??= RenewalType::Manual;

            if (blank($lease->lease_number)) {
                $lease->lease_number = self::generateLeaseNumber();
            }
        });
    }

    /**
     * Generate the next sequential lease number for the current year in the
     * format LEASE-2026-0001. Callers should run this inside a transaction to
     * avoid race conditions on the sequence.
     */
    public static function generateLeaseNumber(?int $year = null): string
    {
        $year ??= (int) now()->format('Y');
        $prefix = sprintf('LEASE-%d-', $year);

        $latest = static::withTrashed()
            ->where('lease_number', 'like', $prefix.'%')
            ->orderByDesc('lease_number')
            ->value('lease_number');

        $sequence = $latest
            ? ((int) substr($latest, strlen($prefix))) + 1
            : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function previousLease(): BelongsTo
    {
        return $this->belongsTo(self::class, 'previous_lease_id');
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(self::class, 'previous_lease_id');
    }

    public function rentPayments(): HasMany
    {
        return $this->hasMany(RentPayment::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function extensions(): HasMany
    {
        return $this->hasMany(LeaseExtension::class);
    }

    public function scopeOwnedBy(Builder $query, User|int $landlord): Builder
    {
        $landlordId = $landlord instanceof User ? $landlord->getKey() : $landlord;

        return $query->where('leases.landlord_id', $landlordId);
    }

    public function scopeAccessibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->ownedBy($user);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('lease_status', LeaseStatus::Active);
    }

    public function scopeExpiringBetween(Builder $query, Carbon $from, Carbon $to): Builder
    {
        return $query->where('lease_status', LeaseStatus::Active)
            ->whereBetween('end_date', [$from->toDateString(), $to->toDateString()]);
    }

    public function isOwnedBy(User $user): bool
    {
        return (int) $this->landlord_id === (int) $user->getKey();
    }

    public function isActive(): bool
    {
        return $this->lease_status === LeaseStatus::Active;
    }

    public function isRenewal(): bool
    {
        return $this->previous_lease_id !== null;
    }
}
