<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Support\Audit;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationCvController extends Controller
{
    public function __invoke(Application $application): StreamedResponse
    {
        Gate::authorize('view', $application);

        $media = $application->cv;

        abort_if($media === null, 404);
        abort_unless(Storage::disk($media->disk)->exists($media->storage_key), 404);

        Audit::log('application.cv_downloaded', $application, 'CV diunduh oleh Admin');

        return Storage::disk($media->disk)->download(
            $media->storage_key,
            'cv-'.$application->reference.'.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }
}
