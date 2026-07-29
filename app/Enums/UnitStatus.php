<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum UnitStatus: string implements HasColor, HasLabel
{
    case Vacant = 'VACANT';
    case Occupied = 'OCCUPIED';
    case Maintenance = 'MAINTENANCE';
    case Reserved = 'RESERVED';

    public function getLabel(): string
    {
        return ucfirst(strtolower($this->value));
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Vacant => 'success',
            self::Occupied => 'primary',
            self::Maintenance => 'warning',
            self::Reserved => 'info',
        };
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
}
