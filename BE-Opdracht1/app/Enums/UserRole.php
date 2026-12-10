<?php

namespace App\Enums;

enum UserRole: string
{
    case Manager = 'manager';
    case Magazijnmedewerker = 'magazijnmedewerker';
    case Klant = 'klant';

    public function label(): string
    {
        return match ($this) {
            self::Manager => 'Manager',
            self::Magazijnmedewerker => 'Magazijnmedewerker',
            self::Klant => 'Klant',
        };
    }
}
