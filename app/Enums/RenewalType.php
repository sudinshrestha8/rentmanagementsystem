<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RenewalType: string implements HasLabel
{
    case Manual = 'MANUAL';
    case Automatic = 'AUTOMATIC';

    public function getLabel(): string
    {
        return ucfirst(strtolower($this->value));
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
