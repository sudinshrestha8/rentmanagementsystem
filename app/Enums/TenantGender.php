<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TenantGender: string implements HasLabel
{
    case Male = 'MALE';
    case Female = 'FEMALE';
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
            ->mapWithKeys(fn (self $gender): array => [$gender->value => $gender->getLabel()])
            ->all();
    }
}
