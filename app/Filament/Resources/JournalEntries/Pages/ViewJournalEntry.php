<?php

namespace App\Filament\Resources\JournalEntries\Pages;

use App\Filament\Resources\JournalEntries\JournalEntryResource;
use App\Models\JournalEntry;
use App\Services\JournalService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use RuntimeException;

class ViewJournalEntry extends ViewRecord
{
    protected static string $resource = JournalEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->color('info')
                ->icon('heroicon-o-arrow-left')
                ->url(static::getResource()::getUrl('index')),
            Action::make('reverse')
                ->label('Balik Jurnal')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('danger')
                // Auto entries are changed from their source document, not here
                ->visible(fn (JournalEntry $record) => $record->isManual() && ! $record->isReversal() && ! $record->isReversed())
                ->requiresConfirmation()
                ->schema([
                    TextInput::make('reason')->label('Alasan')->required(),
                ])
                ->action(function (array $data, JournalEntry $record, $livewire): void {
                    try {
                        app(JournalService::class)->reverse($record, $data['reason']);
                    } catch (RuntimeException $e) {
                        Notification::make()->danger()->title($e->getMessage())->send();

                        return;
                    }

                    Notification::make()->success()->title('Jurnal dibalik')->send();

                    $livewire->redirect(JournalEntryResource::getUrl('view', ['record' => $record]));
                }),
        ];
    }
}
