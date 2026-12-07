<?php

namespace App;

enum MediaVisibility: string
{
    case Public = 'public';
    case Private = 'private';

    public function label(): string
    {
        return match ($this) {
            self::Public => 'Editorial publik',
            self::Private => 'Privat',
        };
    }
}
