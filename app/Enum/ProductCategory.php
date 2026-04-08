<?php

namespace App\Enum;

enum ProductCategory: string
{
    //
    case Chair = 'chair';
    case Table = 'table';
    case Sofa = 'sofa';
    case Lamp = 'lamp';

    public function label(): string
    {
        return match ($this) {
            self::Chair => 'Chair',
            self::Table => 'Table',
            self::Sofa => 'Sofa',
            self::Lamp => 'Lamp',
        };
    }
}
