<?php

namespace App\Http\Controllers;

use App\ComplaintStatus;
use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\ComplaintEvent;
use App\Models\SiteSetting;
use App\Models\SlaPolicy;
use App\Services\PrivateUploadService;
use App\Support\Audit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    public function create(): View
    {
        return view('pages.complaints.create', [
            'settings' => SiteSetting::current(),
            'title' => __('site.complaints'),
            'metaTitle' => __('site.complaints_meta_title'),
            'metaDescription' => __('site.complaints_meta'),
            'categories' => ['lingkungan', 'operasional', 'sosial', 'lainnya'],
            'alternates' => [
                'id' => route('complaints.create', ['locale' => 'id']),
                'en' => route('complaints.create', ['locale' => 'en']),
            ],
        ]);
    }

    public function store(StoreComplaintRequest $request, PrivateUploadService $uploads): RedirectResponse
    {
        $data = $request->validated();
        $code = Str::random(40);
        $policy = SlaPolicy::query()
            ->where('category', $data['category'])
            ->where('active', true)
            ->orderByDesc('version')
            ->first();

        $complaint = DB::transaction(function () use ($data, $code, $policy): Complaint {
            return Complaint::create([
                'ticket_number' => $this->ticketNumber(),
                'access_token_hash' => hash('sha256', $code),
                'category' => $data['category'],
                'location' => $data['location'],
                'occurred_on' => $data['occurred_on'] ?? null,
                'description' => $data['description'],
                'anonymous' => (bool) ($data['anonymous'] ?? false),
                'name' => $data['name'] ?? null,
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'status' => ComplaintStatus::New,
                'first_response_due_at' => now()->addHours($policy?->response_hours ?? config('terraqua.sla_defaults.response_hours')),
                'resolution_due_at' => now()->addHours($policy?->resolution_hours ?? config('terraqua.sla_defaults.resolution_hours')),
                'privacy_version' => config('terraqua.privacy_version', 'v1'),
                'consent_at' => now(),
            ]);
        });

        ComplaintEvent::create([
            'complaint_id' => $complaint->id,
            'actor_id' => null,
            'from_status' => null,
            'to_status' => ComplaintStatus::New->value,
            'internal_note' => 'Laporan diterima melalui situs.',
        ]);

        foreach ($request->file('proofs', []) as $file) {
            try {
                $uploads->store($file, $complaint, 'Bukti laporan '.$complaint->ticket_number);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        Audit::log('complaint.created', $complaint, 'Laporan masyarakat diterima');

        return redirect()
            ->route('complaints.received', ['locale' => app()->getLocale()])
            ->with('complaint_ticket', $complaint->ticket_number)
            ->with('complaint_code', $code);
    }

    public function received(Request $request): View|RedirectResponse
    {
        $ticket = $request->session()->get('complaint_ticket');
        $code = $request->session()->get('complaint_code');

        if (! $ticket || ! $code) {
            return redirect()->route('complaints.track');
        }

        return view('pages.complaints.received', [
            'settings' => SiteSetting::current(),
            'ticket' => $ticket,
            'code' => $code,
            'title' => __('site.complaint_received'),
            'alternates' => [
                'id' => route('complaints.create', ['locale' => 'id']),
                'en' => route('complaints.create', ['locale' => 'en']),
            ],
        ]);
    }

    public function trackForm(): View
    {
        return view('pages.complaints.track', [
            'settings' => SiteSetting::current(),
            'complaint' => null,
            'events' => collect(),
            'title' => __('site.track_complaint'),
            'alternates' => [
                'id' => route('complaints.track', ['locale' => 'id']),
                'en' => route('complaints.track', ['locale' => 'en']),
            ],
        ]);
    }

    public function track(Request $request): View
    {
        $request->validate([
            'ticket' => ['required', 'string', 'max:40'],
            'code' => ['required', 'string', 'max:80'],
        ]);

        $key = 'complaint-track:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 6)) {
            abort(429, 'Terlalu banyak percobaan. Coba lagi nanti.');
        }
        RateLimiter::hit($key, 60);

        $complaint = Complaint::query()
            ->where('ticket_number', $request->string('ticket')->toString())
            ->first();

        $valid = $complaint !== null
            && hash_equals($complaint->access_token_hash, hash('sha256', $request->string('code')->toString()));

        if (! $valid) {
            return view('pages.complaints.track', [
                'settings' => SiteSetting::current(),
                'complaint' => null,
                'events' => collect(),
                'error' => __('site.track_invalid'),
                'title' => __('site.track_complaint'),
                'alternates' => [
                    'id' => route('complaints.track', ['locale' => 'id']),
                    'en' => route('complaints.track', ['locale' => 'en']),
                ],
            ]);
        }

        $events = $complaint->events()
            ->whereNotNull('public_response')
            ->whereNotNull('response_approved_at')
            ->get();

        return view('pages.complaints.track', [
            'settings' => SiteSetting::current(),
            'complaint' => $complaint,
            'events' => $events,
            'title' => __('site.track_complaint'),
            'alternates' => [
                'id' => route('complaints.track', ['locale' => 'id']),
                'en' => route('complaints.track', ['locale' => 'en']),
            ],
        ]);
    }

    private function ticketNumber(): string
    {
        do {
            $ticket = 'TQ-CMP-'.now()->setTimezone(config('app.display_timezone'))->format('Y').'-'.strtoupper(Str::random(5));
        } while (Complaint::query()->where('ticket_number', $ticket)->exists());

        return $ticket;
    }
}
