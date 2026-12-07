<?php

namespace App;

enum DocumentStatus: string
{
    case Draft = 'draft';
    case Review = 'review';
    case Approved = 'approved';
    case Published = 'published';
    case Revoked = 'revoked';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Review => 'Tinjauan',
            self::Approved => 'Disetujui',
            self::Published => 'Terbit',
            self::Revoked => 'Dicabut',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Published => 'success',
            self::Approved => 'info',
            self::Review => 'warning',
            self::Revoked => 'danger',
            default => 'gray',
        };
    }
}
