<?php

namespace App\Enums;

enum UnitPermission: string
{
    case ViewAny = 'units.viewAny';
    case View = 'units.view';
    case Create = 'units.create';
    case Update = 'units.update';
    case Delete = 'units.delete';
    case Restore = 'units.restore';
    case ForceDelete = 'units.forceDelete';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
