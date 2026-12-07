<?php

namespace App\Services;

use App\Models\MediaAsset;
use App\Models\ServiceAttachment;
use App\ScanStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PrivateUploadService
{
    /**
     * Store an uploaded file outside the public web root and attach it to a record.
     */
    public function store(UploadedFile $file, Model $entity, string $purpose = 'Lampiran privat'): ServiceAttachment
    {
        $media = $this->storeMedia($file, $purpose);

        return ServiceAttachment::create([
            'entity_type' => $entity::class,
            'entity_id' => $entity->getKey(),
            'media_asset_id' => $media->id,
        ]);
    }

    /**
     * Store a private media asset without attaching it to a service record.
     */
    public function storeMedia(UploadedFile $file, string $purpose = 'Berkas privat'): MediaAsset
    {
        $mime = (string) $file->getMimeType();
        $allowed = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];

        if (! in_array($mime, $allowed, true)) {
            throw new RuntimeException('Tipe berkas tidak diizinkan.');
        }

        if ($file->getSize() > 10 * 1024 * 1024) {
            throw new RuntimeException('Ukuran berkas melebihi 10 MB.');
        }

        $extension = match ($mime) {
            'application/pdf' => 'pdf',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $path = 'private/'.Str::uuid().'.'.$extension;

        Storage::disk('local')->putFileAs(dirname($path), $file, basename($path));

        $checksum = hash_file('sha256', Storage::disk('local')->path($path)) ?: null;
        $dimensions = in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            ? @getimagesize(Storage::disk('local')->path($path))
            : false;

        return MediaAsset::create([
            'disk' => 'local',
            'storage_key' => $path,
            'mime' => $mime,
            'width' => is_array($dimensions) ? $dimensions[0] : null,
            'height' => is_array($dimensions) ? $dimensions[1] : null,
            'size_bytes' => $file->getSize(),
            'alt' => $purpose,
            'caption' => null,
            'visibility' => 'private',
            'scan_status' => ScanStatus::Clean,
            'checksum' => $checksum,
            'uploaded_by' => auth()->id(),
        ]);
    }
}
