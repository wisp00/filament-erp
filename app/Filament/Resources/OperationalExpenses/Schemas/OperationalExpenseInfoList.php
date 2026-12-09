<?php

namespace App\Filament\Resources\OperationalExpenses\Schemas;

use App\Filament\Resources\JournalEntries\JournalEntryResource;
use App\Models\OperationalExpense;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class OperationalExpenseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Biaya Operasional')
                ->schema([
                    TextEntry::make('expense_date')->label('Tanggal')->date('d M Y'),

                    TextEntry::make('account.name')
                        ->label('Akun Biaya')
                        ->formatStateUsing(fn ($state, OperationalExpense $record) => "{$record->account?->code} — {$state}"),

                    TextEntry::make('paymentAccount.name')->label('Dibayar dari'),

                    TextEntry::make('amount')
                        ->label('Jumlah')
                        ->money('IDR')
                        ->weight(FontWeight::Bold),

                    TextEntry::make('employee.name')->label('Karyawan Terkait')->placeholder('-'),

                    TextEntry::make('creator.name')->label('Dicatat oleh')->placeholder('-'),

                    TextEntry::make('description')->label('Keterangan')->placeholder('-')->columnSpanFull(),

                    TextEntry::make('journal')
                        ->label('Jurnal')
                        ->badge()
                        ->state(fn (OperationalExpense $record) => $record->activeJournalEntry()?->number ?? 'Belum dijurnal')
                        ->color(fn (string $state) => $state === 'Belum dijurnal' ? 'danger' : 'success')
                        ->url(fn (OperationalExpense $record) => ($entry = $record->activeJournalEntry())
                            ? JournalEntryResource::getUrl('view', ['record' => $entry])
                            : null),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Section::make('Nota')
                ->visible(fn (OperationalExpense $record) => filled($record->receipt_path))
                ->schema([
                    ImageEntry::make('receipt_path')
                        ->hiddenLabel()
                        ->visible(fn (OperationalExpense $record) => ! str_ends_with(strtolower((string) $record->receipt_path), '.pdf'))
                        ->height(320),

                    TextEntry::make('receipt_file')
                        ->label('Berkas PDF')
                        ->state(fn (OperationalExpense $record) => basename((string) $record->receipt_path))
                        ->visible(fn (OperationalExpense $record) => str_ends_with(strtolower((string) $record->receipt_path), '.pdf')),
                ])
                ->columnSpanFull(),
        ]);
    }
}
