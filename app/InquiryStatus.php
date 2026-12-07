<?php

namespace App;

enum InquiryStatus: string
{
    case New = 'new';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Baru',
            self::Closed => 'Ditutup',
        };
    }
}
