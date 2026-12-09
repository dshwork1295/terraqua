<?php

namespace App\Http\Controllers;

use App\ApplicationStatus;
use App\ContentStatus;
use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use App\Models\ApplicationEvent;
use App\Models\SiteSetting;
use App\Models\Vacancy;
use App\Models\VacancyTranslation;
use App\Services\PrivateUploadService;
use App\Support\Audit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JobController extends Controller
{
    public function index(): View
    {
        $vacancies = Vacancy::query()
            ->open()
            ->whereHas('translations', fn ($query) => $query->where('locale', app()->getLocale())->where('status', ContentStatus::Published))
            ->with('translation')
            ->orderBy('close_at')
            ->get();

        return view('pages.jobs.index', [
            'settings' => SiteSetting::current(),
            'vacancies' => $vacancies,
            'title' => __('site.careers'),
            'metaTitle' => __('site.careers_meta_title'),
            'metaDescription' => __('site.careers_meta'),
            'alternates' => [
                'id' => route('jobs.index', ['locale' => 'id']),
                'en' => route('jobs.index', ['locale' => 'en']),
            ],
        ]);
    }

    public function show(string $locale, string $slug): View
    {
        $translation = $this->findTranslation($slug);

        return view('pages.jobs.show', [
            'settings' => SiteSetting::current(),
            'translation' => $translation,
            'vacancy' => $translation->vacancy,
            'title' => $translation->title,
            'metaTitle' => $translation->meta_title ?? $translation->title,
            'metaDescription' => $translation->meta_description ?? $translation->summary,
            'alternates' => $this->alternates($translation),
        ]);
    }

    public function apply(string $locale, string $slug): View
    {
        $translation = $this->findTranslation($slug);

        abort_unless($translation->vacancy->isOpen(), 404);

        return view('pages.jobs.apply', [
            'settings' => SiteSetting::current(),
            'translation' => $translation,
            'vacancy' => $translation->vacancy,
            'title' => __('site.apply').' — '.$translation->title,
            'alternates' => $this->alternates($translation),
        ]);
    }

    public function store(StoreApplicationRequest $request, string $locale, string $slug, PrivateUploadService $uploads): RedirectResponse
    {
        $translation = $this->findTranslation($slug);

        abort_unless($translation->vacancy->isOpen(), 404);

        $data = $request->validated();

        $application = DB::transaction(function () use ($data, $translation): Application {
            return Application::create([
                'vacancy_id' => $translation->vacancy_id,
                'reference' => $this->reference(),
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'domicile' => $data['domicile'] ?? null,
                'experience' => $data['experience'] ?? null,
                'cover_letter' => $data['cover_letter'] ?? null,
                'status' => ApplicationStatus::Received,
                'privacy_version' => config('terraqua.privacy_version', 'v1'),
                'consent_at' => now(),
                'received_at' => now(),
            ]);
        });

        $media = $uploads->storeMedia($request->file('cv'), 'CV '.$application->reference);
        $application->update(['cv_asset_id' => $media->id]);

        ApplicationEvent::create([
            'application_id' => $application->id,
            'actor_id' => null,
            'from_status' => null,
            'to_status' => ApplicationStatus::Received->value,
            'note' => 'Lamaran diterima melalui situs.',
        ]);

        Audit::log('application.created', $application, 'Lamaran diterima');

        return redirect()
            ->route('jobs.received', ['locale' => app()->getLocale()])
            ->with('application_reference', $application->reference);
    }

    public function received(): View|RedirectResponse
    {
        $reference = session('application_reference');

        if (! $reference) {
            return redirect()->route('jobs.index');
        }

        return view('pages.jobs.received', [
            'settings' => SiteSetting::current(),
            'reference' => $reference,
            'title' => __('site.application_received'),
            'alternates' => [
                'id' => route('jobs.index', ['locale' => 'id']),
                'en' => route('jobs.index', ['locale' => 'en']),
            ],
        ]);
    }

    private function findTranslation(string $slug): VacancyTranslation
    {
        return VacancyTranslation::query()
            ->published()
            ->where('locale', app()->getLocale())
            ->where('slug', $slug)
            ->whereHas('vacancy', fn ($query) => $query->whereIn('status', ['published', 'closed']))
            ->with('vacancy')
            ->firstOrFail();
    }

    /**
     * @return array<string, string>
     */
    private function alternates(VacancyTranslation $translation): array
    {
        return VacancyTranslation::query()
            ->published()
            ->where('vacancy_id', $translation->vacancy_id)
            ->get()
            ->mapWithKeys(fn (VacancyTranslation $alternate): array => [
                $alternate->locale => route('jobs.show', ['locale' => $alternate->locale, 'slug' => $alternate->slug]),
            ])
            ->all();
    }

    private function reference(): string
    {
        do {
            $reference = 'TQ-JOB-'.now()->setTimezone(config('app.display_timezone'))->format('Y').'-'.strtoupper(Str::random(5));
        } while (Application::query()->where('reference', $reference)->exists());

        return $reference;
    }
}
