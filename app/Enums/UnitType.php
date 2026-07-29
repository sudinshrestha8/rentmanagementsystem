<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum UnitType: string implements HasLabel
{
    case Room = 'ROOM';
    case Flat = 'FLAT';
    case Apartment = 'APARTMENT';
    case Office = 'OFFICE';
    case Shop = 'SHOP';
    case Warehouse = 'WAREHOUSE';
    case Other = 'OTHER';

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
}
