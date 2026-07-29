<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'ADMIN';
    case Landlord = 'LANDLORD';
    case Tenant = 'TENANT';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Landlord => 'Landlord',
            self::Tenant => 'Tenant',
        };
    }

    public function permissionName(): string
    {
        return strtolower($this->value);
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
