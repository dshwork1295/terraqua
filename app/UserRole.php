<?php

namespace App;

enum UserRole: string
{
    case Admin = 'admin';
    case Publikasi = 'publikasi';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Publikasi => 'Publikasi',
        };
    }
}
