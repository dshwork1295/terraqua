<?php

namespace App\Filament\Pages;

use App\ApplicationStatus;
use App\ComplaintStatus;
use App\DocumentStatus;
use App\InquiryStatus;
use App\Models\Application;
use App\Models\Complaint;
use App\Models\ContentRevision;
use App\Models\Document;
use App\Models\Inquiry;
use App\RevisionStatus;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class Analytics extends Page
{
    protected string $view = 'filament.pages.analytics';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Analytics';

    protected static ?int $navigationSort = 90;

    public int $days = 30;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    /**
     * @return array<string, int>
     */
    public function getMetrics(): array
    {
        $since = now()->subDays($this->days);

        return [
            'inquiries_received' => Inquiry::query()->where('created_at', '>=', $since)->count(),
            'inquiries_open' => Inquiry::query()->where('status', InquiryStatus::New)->count(),
            'complaints_received' => Complaint::query()->where('created_at', '>=', $since)->count(),
            'complaints_open' => Complaint::query()
                ->whereNotIn('status', [ComplaintStatus::Resolved->value, ComplaintStatus::Closed->value])
                ->count(),
            'complaints_overdue' => Complaint::query()
                ->whereNull('closed_at')
                ->whereNotNull('resolution_due_at')
                ->where('resolution_due_at', '<', now())
                ->count(),
            'applications_received' => Application::query()->where('created_at', '>=', $since)->count(),
            'applications_new' => Application::query()->where('status', ApplicationStatus::Received)->count(),
            'documents_published' => Document::query()->where('status', DocumentStatus::Published)->count(),
            'revisions_pending' => ContentRevision::query()->where('status', RevisionStatus::Review)->count(),
        ];
    }
}
