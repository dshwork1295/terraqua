<?php

namespace App\Http\Controllers;

use App\DocumentStatus;
use App\Models\Document;
use App\Models\SiteSetting;
use App\Support\Audit;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadsController extends Controller
{
    public function index(): View
    {
        $documents = Document::query()
            ->published()
            ->whereNotNull('file_path')
            ->orderBy('category')
            ->orderBy('title')
            ->get();

        return view('pages.downloads.index', [
            'settings' => SiteSetting::current(),
            'documents' => $documents,
            'title' => __('site.downloads'),
            'metaTitle' => __('site.downloads').' — '.SiteSetting::current()->site_name,
            'metaDescription' => __('site.downloads_intro'),
            'alternates' => [
                'id' => route('downloads.index', ['locale' => 'id']),
                'en' => route('downloads.index', ['locale' => 'en']),
            ],
        ]);
    }

    public function download(string $locale, Document $document): StreamedResponse
    {
        abort_unless($document->status === DocumentStatus::Published, 404);
        abort_if(blank($document->file_path), 404);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        Audit::log('document.downloaded', $document, 'Unduhan dokumen publik');

        return Storage::disk('local')->download(
            $document->file_path,
            str($document->title)->slug().'-v'.$document->version.'.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }
}
