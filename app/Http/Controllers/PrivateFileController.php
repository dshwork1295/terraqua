<?php

namespace App\Http\Controllers;

use App\Models\ServiceAttachment;
use App\ScanStatus;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateFileController extends Controller
{
    public function __invoke(Request $request, ServiceAttachment $attachment): StreamedResponse
    {
        Gate::authorize('view', $attachment);

        $media = $attachment->media;

        abort_if($media === null, 404);
        abort_if($media->scan_status === ScanStatus::Quarantined, 423, 'Berkas dalam karantina.');
        abort_unless(Storage::disk($media->disk)->exists($media->storage_key), 404);

        Audit::log('private_file.downloaded', $attachment, 'Unduhan berkas privat');

        return Storage::disk($media->disk)->download(
            $media->storage_key,
            basename($media->storage_key),
            ['Content-Type' => $media->mime ?? 'application/octet-stream'],
        );
    }
}
