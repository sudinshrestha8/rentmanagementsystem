<?php

namespace App\Enums;

enum PropertyType: string
{
    case House = 'HOUSE';
    case Apartment = 'APARTMENT';
    case Commercial = 'COMMERCIAL';
    case Hostel = 'HOSTEL';
    case Office = 'OFFICE';
    case Shop = 'SHOP';

    public function label(): string
    {
        return match ($this) {
            self::House => 'House',
            self::Apartment => 'Apartment',
            self::Commercial => 'Commercial',
            self::Hostel => 'Hostel',
            self::Office => 'Office',
            self::Shop => 'Shop',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
