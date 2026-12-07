<?php

namespace App;

enum RevisionStatus: string
{
    case Draft = 'draft';
    case Review = 'review';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Published = 'published';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Review => 'Menunggu tinjauan',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::Published => 'Terbit',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Review => 'warning',
            self::Approved => 'success',
            self::Rejected => 'danger',
            self::Published => 'success',
        };
    }
}
