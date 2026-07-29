<?php

namespace App\Enums;

enum TenantPermission: string
{
    case ViewAny = 'tenants.viewAny';
    case View = 'tenants.view';
    case Create = 'tenants.create';
    case Update = 'tenants.update';
    case Delete = 'tenants.delete';
    case Restore = 'tenants.restore';
    case ForceDelete = 'tenants.forceDelete';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
