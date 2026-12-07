<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Inquiry;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function inquiries(Request $request): StreamedResponse
    {
        Gate::authorize('viewAny', Inquiry::class);

        $query = Inquiry::query()->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        Audit::log('inquiry.exported', null, 'Ekspor inquiry CSV');

        return $this->csv('inquiries.csv', [
            'Reference', 'Name', 'Company', 'Email', 'Phone', 'Type', 'Status', 'Created',
        ], $query->cursor()->map(fn (Inquiry $inquiry): array => [
            $inquiry->reference,
            $inquiry->name,
            $inquiry->company,
            $inquiry->email,
            $inquiry->phone,
            $inquiry->partnership_type->value,
            $inquiry->status->value,
            $inquiry->created_at?->toIso8601String(),
        ]));
    }

    public function applications(): StreamedResponse
    {
        Gate::authorize('viewAny', Application::class);

        Audit::log('application.exported', null, 'Ekspor lamaran CSV');

        return $this->csv('applications.csv', [
            'Reference', 'Vacancy', 'Name', 'Email', 'Phone', 'Status', 'Received',
        ], Application::query()->with('vacancy.translations')->orderByDesc('received_at')->cursor()->map(fn (Application $application): array => [
            $application->reference,
            $application->vacancy?->translations->firstWhere('locale', 'id')?->title,
            $application->full_name,
            $application->email,
            $application->phone,
            $application->status->value,
            $application->received_at?->toIso8601String(),
        ]));
    }

    /**
     * @param  array<int, string>  $headings
     * @param  iterable<array<int, mixed>>  $rows
     */
    private function csv(string $filename, array $headings, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headings, $rows): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headings);

            foreach ($rows as $row) {
                fputcsv($handle, array_map(fn ($value): string => $this->neutralize((string) $value), $row));
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function neutralize(string $value): string
    {
        return preg_match('/^[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }
}
