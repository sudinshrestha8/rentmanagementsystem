<?php

namespace App\Enums;

enum LeasePermission: string
{
    case ViewAny = 'leases.viewAny';
    case View = 'leases.view';
    case Create = 'leases.create';
    case Update = 'leases.update';
    case Delete = 'leases.delete';
    case Restore = 'leases.restore';
    case ForceDelete = 'leases.forceDelete';
    case Renew = 'leases.renew';
    case Terminate = 'leases.terminate';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
