<?php

namespace App\Filament\Resources\Inquiries\Pages;

use App\Filament\Resources\Inquiries\InquiryResource;
use App\Models\InquiryEvent;
use App\Support\Audit;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditInquiry extends EditRecord
{
    protected static string $resource = InquiryResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $fromStatus = $record->status->value;
        $fromAssignee = $record->assigned_to;

        $updated = parent::handleRecordUpdate($record, $data);

        if ($fromStatus !== $updated->status->value || $fromAssignee !== $updated->assigned_to) {
            InquiryEvent::create([
                'inquiry_id' => $updated->id,
                'actor_id' => auth()->id(),
                'type' => 'status',
                'from_status' => $fromStatus,
                'to_status' => $updated->status->value,
                'note' => $updated->admin_note,
            ]);

            Audit::log('inquiry.updated', $updated, 'Status atau penugasan inquiry diperbarui');
        }

        return $updated;
    }
}
