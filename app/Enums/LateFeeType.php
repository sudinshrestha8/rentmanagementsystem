<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum LateFeeType: string implements HasLabel
{
    case Fixed = 'FIXED';
    case Percentage = 'PERCENTAGE';

    public function getLabel(): string
    {
        return match ($this) {
            self::Fixed => 'Fixed amount',
            self::Percentage => 'Percentage of rent',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $type): array => [$type->value => $type->getLabel()])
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
