<?php

namespace App\Filament\Widgets;

use App\ApplicationStatus;
use App\ComplaintStatus;
use App\InquiryStatus;
use App\Models\Application;
use App\Models\Complaint;
use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OperationsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Inquiry baru', Inquiry::query()->where('status', InquiryStatus::New)->count())
                ->description('Belum ditindaklanjuti')
                ->color('warning'),
            Stat::make('Pengaduan aktif', Complaint::query()
                ->whereNotIn('status', [ComplaintStatus::Resolved->value, ComplaintStatus::Closed->value])
                ->count())
                ->description('Belum selesai'),
            Stat::make('Pengaduan terlambat', Complaint::query()
                ->whereNull('closed_at')
                ->whereNotNull('resolution_due_at')
                ->where('resolution_due_at', '<', now())
                ->count())
                ->description('Melewati tenggat SLA')
                ->color('danger'),
            Stat::make('Lamaran baru', Application::query()->where('status', ApplicationStatus::Received)->count())
                ->description('Menunggu screening'),
        ];
    }
}
