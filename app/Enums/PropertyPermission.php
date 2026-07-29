<?php

namespace App\Enums;

enum PropertyPermission: string
{
    case ViewAny = 'properties.viewAny';
    case View = 'properties.view';
    case Create = 'properties.create';
    case Update = 'properties.update';
    case Delete = 'properties.delete';
    case Restore = 'properties.restore';
    case ForceDelete = 'properties.forceDelete';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
