<?php

namespace App\Models;

use App\Enums\UnitStatus;
use App\Enums\UnitType;
use Database\Factories\UnitFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Unit extends Model
{
    /** @use HasFactory<UnitFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'property_id',
        'unit_number',
        'floor_number',
        'unit_type',
        'bedrooms',
        'bathrooms',
        'area_sqft',
        'monthly_rent',
        'security_deposit',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'unit_type' => UnitType::class,
            'status' => UnitStatus::class,
            'floor_number' => 'integer',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'monthly_rent' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'area_sqft' => 'decimal:2',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('units')
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $event): string => match ($event) {
                'created' => 'Created Unit',
                'updated' => 'Updated Unit',
                'deleted' => 'Deleted Unit',
                'restored' => 'Restored Unit',
                default => ucfirst($event).' Unit',
            });
    }

    protected static function booted(): void
    {
        static::creating(function (Unit $unit): void {
            $unit->status ??= UnitStatus::Vacant;
        });
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function scopeAccessibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->whereHas(
            'property',
            fn (Builder $propertyQuery): Builder => $propertyQuery
                ->where('landlord_id', $user->getKey()),
        );
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->property()
            ->where('landlord_id', $user->getKey())
            ->exists();
    }
}
