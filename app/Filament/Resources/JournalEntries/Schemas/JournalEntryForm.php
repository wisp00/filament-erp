<?php

namespace App\Filament\Resources\JournalEntries\Schemas;

use App\Models\ChartOfAccount;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class JournalEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Jurnal')
                ->schema([
                    TextInput::make('number')
                        ->label('No. Jurnal')
                        ->visibleOn('view'),

                    DatePicker::make('entry_date')
                        ->label('Tanggal')
                        ->default(now())
                        ->required(),

                    TextInput::make('description')
                        ->label('Keterangan')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(2),
                ])
                ->columns(4)
                ->columnSpanFull(),

            Section::make('Baris Jurnal')
                ->description('Total debit harus sama dengan total kredit. Isi salah satu saja per baris.')
                ->schema([
                    Repeater::make('lines')
                        ->hiddenLabel()
                        ->relationship('lines')
                        ->schema([
                            Select::make('account_id')
                                ->label('Akun')
                                ->options(fn (string $operation) => ChartOfAccount::query()
                                    ->where('is_postable', true)
                                    ->when($operation === 'create', fn ($q) => $q->where('is_active', true))
                                    ->orderBy('code')
                                    ->get()
                                    ->mapWithKeys(fn ($a) => [$a->id => "{$a->code} — {$a->name}"]))
                                ->searchable()
                                ->required()
                                ->columnSpan(2),

                            TextInput::make('debit')
                                ->label('Debit')
                                ->numeric()->prefix('Rp')->default(0)->minValue(0)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (Get $get, Set $set) => self::totals($get, $set, '../../'))
                                ->required(),

                            TextInput::make('credit')
                                ->label('Kredit')
                                ->numeric()->prefix('Rp')->default(0)->minValue(0)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (Get $get, Set $set) => self::totals($get, $set, '../../'))
                                ->required(),

                            TextInput::make('description')
                                ->label('Catatan baris')
                                ->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->defaultItems(2)
                        ->minItems(2)
                        ->addActionLabel('Tambah Baris')
                        ->deleteAction(fn (Action $action) => $action->after(
                            fn (Get $get, Set $set) => self::totals($get, $set)
                        )),

                    TextInput::make('total_debit')
                        ->label('Total Debit')
                        ->prefix('Rp')->numeric()->default(0)
                        ->readOnly()->dehydrated(false)->visibleOn('create'),

                    TextInput::make('total_credit')
                        ->label('Total Kredit')
                        ->prefix('Rp')->numeric()->default(0)
                        ->readOnly()->dehydrated(false)->visibleOn('create'),

                    TextInput::make('difference')
                        ->label('Selisih (harus 0)')
                        ->prefix('Rp')->numeric()->default(0)
                        ->readOnly()->dehydrated(false)->visibleOn('create'),
                ])
                ->columns(1)
                ->columnSpanFull(),
        ]);
    }

    private static function totals(Get $get, Set $set, string $prefix = ''): void
    {
        $lines  = collect($get("{$prefix}lines") ?? []);
        $debit  = round($lines->sum(fn ($l) => (float) ($l['debit'] ?? 0)), 2);
        $credit = round($lines->sum(fn ($l) => (float) ($l['credit'] ?? 0)), 2);

        $set("{$prefix}total_debit", $debit);
        $set("{$prefix}total_credit", $credit);
        $set("{$prefix}difference", round($debit - $credit, 2));
    }
}