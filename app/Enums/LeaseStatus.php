<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum LeaseStatus: string implements HasColor, HasLabel
{
    case Draft = 'DRAFT';
    case Pending = 'PENDING';
    case Active = 'ACTIVE';
    case Expired = 'EXPIRED';
    case Terminated = 'TERMINATED';
    case Cancelled = 'CANCELLED';

    public function getLabel(): string
    {
        return ucfirst(strtolower($this->value));
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Pending => 'warning',
            self::Active => 'success',
            self::Expired => 'info',
            self::Terminated => 'danger',
            self::Cancelled => 'gray',
        };
    }

    /**
     * Statuses that represent a lease actively holding a unit.
     */
    public function occupiesUnit(): bool
    {
        return $this === self::Active;
    }

    /**
     * Statuses that no longer bind the lease to a unit.
     */
    public function isClosed(): bool
    {
        return in_array($this, [self::Expired, self::Terminated, self::Cancelled], true);
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status): array => [$status->value => $status->getLabel()])
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
