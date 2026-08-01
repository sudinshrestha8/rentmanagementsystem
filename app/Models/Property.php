<?php

namespace App\Models;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'landlord_id',
        'property_name',
        'property_type',
        'description',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'latitude',
        'longitude',
        'total_units',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'property_type' => PropertyType::class,
            'status' => PropertyStatus::class,
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'total_units' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('properties')
            ->logOnly([
                'landlord_id',
                'property_name',
                'property_type',
                'description',
                'address',
                'city',
                'state',
                'country',
                'postal_code',
                'latitude',
                'longitude',
                'total_units',
                'status',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $event): string => match ($event) {
                'created' => 'Created Property',
                'updated' => 'Updated Property',
                'deleted' => 'Deleted Property',
                'restored' => 'Restored Property',
                default => ucfirst($event).' Property',
            });
    }

    protected static function booted(): void
    {
        static::creating(function (Property $property): void {
            if (blank($property->country)) {
                $property->country = 'Nepal';
            }

            if ($property->total_units === null) {
                $property->total_units = 0;
            }

            if ($property->status === null) {
                $property->status = PropertyStatus::Active;
            }
        });

        static::deleting(function (Property $property): void {
            if ($property->isForceDeleting() && $property->units()->exists()) {
                throw new \LogicException(
                    'Soft delete all units before permanently deleting this property.'
                );
            }
        });
    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    /**
     * Keep total_units in sync with the real number of active (non-trashed)
     * units. Saved quietly so this derived update does not create activity-log
     * noise or fire additional model events.
     */
    public function syncTotalUnits(): void
    {
        $count = $this->units()->count();

        if ((int) $this->getAttribute('total_units') === $count) {
            return;
        }

        $this->forceFill(['total_units' => $count])->saveQuietly();
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function scopeOwnedBy(Builder $query, User|int $landlord): Builder
    {
        $landlordId = $landlord instanceof User ? $landlord->id : $landlord;

        return $query->where('landlord_id', $landlordId);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', PropertyStatus::Active);
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', PropertyStatus::Inactive);
    }

    public function scopeOfType(Builder $query, PropertyType|string $type): Builder
    {
        $value = $type instanceof PropertyType ? $type->value : $type;

        return $query->where('property_type', $value);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%'.$term.'%';

        return $query->where(function (Builder $builder) use ($like) {
            $builder->where('property_name', 'like', $like)
                ->orWhere('address', 'like', $like)
                ->orWhere('city', 'like', $like)
                ->orWhere('state', 'like', $like)
                ->orWhere('postal_code', 'like', $like);
        });
    }

    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->address,
            $this->city,
            $this->state,
            $this->postal_code,
            $this->country,
        ])->filter()->implode(', ');
    }

    public function isOwnedBy(User $user): bool
    {
        return (int) $this->landlord_id === (int) $user->id;
    }
}
