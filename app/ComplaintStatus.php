<?php

namespace App;

enum ComplaintStatus: string
{
    case New = 'new';
    case Verification = 'verification';
    case NeedsInformation = 'needs_information';
    case Assigned = 'assigned';
    case InProgress = 'in_progress';
    case ResponseReview = 'response_review';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Baru',
            self::Verification => 'Verifikasi',
            self::NeedsInformation => 'Perlu informasi',
            self::Assigned => 'Ditugaskan',
            self::InProgress => 'Diproses',
            self::ResponseReview => 'Tinjau tanggapan',
            self::Resolved => 'Selesai',
            self::Closed => 'Ditutup',
        };
    }

    public function publicLabel(string $locale = 'id'): string
    {
        $en = $locale === 'en';

        return match ($this) {
            self::New, self::Verification, self::Assigned, self::InProgress, self::ResponseReview => $en ? 'In progress' : 'Diproses',
            self::NeedsInformation => $en ? 'Needs information' : 'Perlu informasi',
            self::Resolved => $en ? 'Resolved' : 'Selesai',
            self::Closed => $en ? 'Closed' : 'Ditutup',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::New, self::Verification => 'warning',
            self::NeedsInformation => 'danger',
            self::Resolved, self::Closed => 'gray',
            default => 'info',
        };
    }
}
