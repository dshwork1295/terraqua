<?php

namespace App\Filament\Resources\Complaints\Actions;

use App\ComplaintStatus;
use App\Models\Complaint;
use App\Models\ComplaintEvent;
use App\Support\Audit;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;

final class ComplaintActions
{
    public static function followUp(): Action
    {
        return Action::make('followUp')
            ->label('Tindak lanjut')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->schema([
                Select::make('status')
                    ->label('Status baru')
                    ->options(collect(ComplaintStatus::cases())
                        ->mapWithKeys(fn (ComplaintStatus $status): array => [$status->value => $status->label()])
                        ->all())
                    ->required(),
                Textarea::make('internal_note')
                    ->label('Catatan internal')
                    ->rows(3)
                    ->maxLength(2000),
                Textarea::make('public_response')
                    ->label('Tanggapan untuk pelapor')
                    ->rows(4)
                    ->maxLength(3000)
                    ->helperText('Hanya tanggapan yang disetujui yang tampil di halaman tracking.'),
                Toggle::make('approve_response')
                    ->label('Setujui tanggapan untuk ditampilkan')
                    ->default(false),
            ])
            ->action(function (Complaint $record, array $data): void {
                $from = $record->status;
                $to = ComplaintStatus::from($data['status']);

                $record->update([
                    'status' => $to,
                    'closed_at' => in_array($to, [ComplaintStatus::Resolved, ComplaintStatus::Closed], true)
                        ? now()
                        : $record->closed_at,
                ]);

                ComplaintEvent::create([
                    'complaint_id' => $record->id,
                    'actor_id' => auth()->id(),
                    'from_status' => $from->value,
                    'to_status' => $to->value,
                    'internal_note' => $data['internal_note'] ?? null,
                    'public_response' => $data['public_response'] ?? null,
                    'response_approved_at' => ($data['approve_response'] ?? false) && filled($data['public_response'] ?? null)
                        ? now()
                        : null,
                ]);

                Audit::log('complaint.updated', $record, 'Status pengaduan diperbarui');
            });
    }
}
