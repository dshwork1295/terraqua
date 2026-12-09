<?php

namespace App\Http\Controllers;

use App\ContentStatus;
use App\Http\Requests\StoreInquiryRequest;
use App\InquiryStatus;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\ProductTranslation;
use App\Models\SiteSetting;
use App\PartnershipType;
use App\Services\PrivateUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class PartnershipController extends Controller
{
    public function show(Request $request): View
    {
        $product = null;
        $slug = (string) $request->query('product');

        if ($slug !== '') {
            $product = ProductTranslation::query()
                ->published()
                ->where('locale', app()->getLocale())
                ->where('slug', $slug)
                ->whereHas('product', fn ($query) => $query->where('status', ContentStatus::Published))
                ->with('product')
                ->first();
        }

        return view('pages.partnership', [
            'settings' => SiteSetting::current(),
            'selectedProduct' => $product,
            'products' => ProductTranslation::query()
                ->published()
                ->where('locale', app()->getLocale())
                ->with('product')
                ->orderBy('name')
                ->get(),
            'types' => PartnershipType::cases(),
            'idempotencyKey' => (string) Str::uuid(),
            'title' => __('site.partnership'),
            'metaTitle' => __('site.partnership_meta_title'),
            'metaDescription' => __('site.partnership_meta'),
            'alternates' => [
                'id' => route('partnership', ['locale' => 'id']),
                'en' => route('partnership', ['locale' => 'en']),
            ],
        ]);
    }

    public function store(StoreInquiryRequest $request, PrivateUploadService $uploads): RedirectResponse
    {
        $data = $request->validated();

        if (filled($data['idempotency_key'] ?? null)) {
            $existing = Inquiry::query()->where('idempotency_key', $data['idempotency_key'])->first();

            if ($existing) {
                return redirect()->route('partnership.success', ['reference' => $existing->reference]);
            }
        }

        $inquiry = DB::transaction(function () use ($data): Inquiry {
            return Inquiry::create([
                'reference' => $this->reference(),
                'name' => $data['name'],
                'company' => $data['company'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'partnership_type' => $data['partnership_type'],
                'product_id' => $data['product_id'] ?? null,
                'requirements' => $data['requirements'] ?? null,
                'message' => $data['message'],
                'status' => InquiryStatus::New,
                'privacy_version' => config('terraqua.privacy_version', 'v1'),
                'consent_at' => now(),
                'idempotency_key' => $data['idempotency_key'] ?? null,
            ]);
        });

        if ($request->hasFile('proposal')) {
            try {
                $uploads->store($request->file('proposal'), $inquiry, 'Proposal kemitraan '.$inquiry->reference);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        $this->notify($inquiry);

        return redirect()->route('partnership.success', ['reference' => $inquiry->reference]);
    }

    public function received(string $reference): View
    {
        return view('pages.partnership-received', [
            'settings' => SiteSetting::current(),
            'reference' => $reference,
            'title' => __('site.inquiry_received'),
            'alternates' => [
                'id' => route('partnership', ['locale' => 'id']),
                'en' => route('partnership', ['locale' => 'en']),
            ],
        ]);
    }

    private function reference(): string
    {
        do {
            $reference = 'TQ-INQ-'.now()->setTimezone(config('app.display_timezone'))->format('Y').'-'.strtoupper(Str::random(5));
        } while (Inquiry::query()->where('reference', $reference)->exists());

        return $reference;
    }

    private function notify(Inquiry $inquiry): void
    {
        $recipient = config('terraqua.inquiry_email');

        if (blank($recipient)) {
            return;
        }

        try {
            Mail::to($recipient)->queue(new InquiryReceived($inquiry));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
