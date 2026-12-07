<?php

namespace App;

enum ScanStatus: string
{
    case Pending = 'pending';
    case Clean = 'clean';
    case Quarantined = 'quarantined';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu pemeriksaan',
            self::Clean => 'Bersih',
            self::Quarantined => 'Karantina',
        };
    }
}
