<?php

namespace App;

enum ApplicationStatus: string
{
    case Received = 'received';
    case Screening = 'screening';
    case Selection = 'selection';
    case Offered = 'offered';
    case Hired = 'hired';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::Received => 'Diterima',
            self::Screening => 'Screening',
            self::Selection => 'Seleksi',
            self::Offered => 'Penawaran',
            self::Hired => 'Diterima kerja',
            self::Rejected => 'Ditolak',
            self::Withdrawn => 'Ditarik',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Hired => 'success',
            self::Rejected, self::Withdrawn => 'gray',
            self::Offered => 'warning',
            default => 'info',
        };
    }
}
