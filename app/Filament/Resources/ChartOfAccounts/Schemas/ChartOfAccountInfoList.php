<?php

namespace App\Filament\Resources\ChartOfAccounts\Schemas;

use App\Models\ChartOfAccount;
use App\Models\JournalLine;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class ChartOfAccountInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Akun')
                ->schema([
                    TextEntry::make('code')->label('Kode')->weight(FontWeight::Bold)->copyable(),

                    TextEntry::make('name')->label('Nama Akun'),

                    TextEntry::make('type')
                        ->label('Tipe')
                        ->badge()
                        ->formatStateUsing(fn (string $state) => match ($state) {
                            'asset'     => 'Aset',
                            'liability' => 'Kewajiban',
                            'equity'    => 'Modal',
                            'revenue'   => 'Pendapatan',
                            'cogs'      => 'HPP',
                            'expense'   => 'Beban',
                            default     => $state,
                        })
                        ->color(fn (string $state) => match ($state) {
                            'asset'     => 'info',
                            'liability' => 'warning',
                            'equity'    => 'primary',
                            'revenue'   => 'success',
                            'cogs'      => 'gray',
                            'expense'   => 'danger',
                            default     => 'gray',
                        }),

                    TextEntry::make('normal_balance')
                        ->label('Saldo Normal')
                        ->formatStateUsing(fn (string $state) => $state === 'debit' ? 'Debit' : 'Kredit'),

                    TextEntry::make('parent')
                        ->label('Akun Induk')
                        ->state(fn (ChartOfAccount $record) => ChartOfAccount::find($record->parent_account_id)?->name)
                        ->placeholder('-'),

                    TextEntry::make('is_postable')
                        ->label('Jenis')
                        ->badge()
                        ->state(fn (ChartOfAccount $record) => $record->is_postable ? 'Bisa diposting' : 'Akun induk (heading)')
                        ->color(fn (string $state) => $state === 'Bisa diposting' ? 'success' : 'gray'),

                    IconEntry::make('is_active')->label('Aktif')->boolean(),

                    TextEntry::make('description')->label('Keterangan')->placeholder('-')->columnSpanFull(),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Section::make('Saldo Buku Besar')
                ->schema([
                    TextEntry::make('total_debit')
                        ->label('Total Debit')
                        ->state(fn (ChartOfAccount $record) => self::totals($record)['debit'])
                        ->money('IDR'),

                    TextEntry::make('total_credit')
                        ->label('Total Kredit')
                        ->state(fn (ChartOfAccount $record) => self::totals($record)['credit'])
                        ->money('IDR'),

                    TextEntry::make('balance')
                        ->label('Saldo')
                        ->state(function (ChartOfAccount $record) {
                            $t = self::totals($record);

                            return $record->normal_balance === 'debit' ? $t['debit'] - $t['credit'] : $t['credit'] - $t['debit'];
                        })
                        ->money('IDR')
                        ->weight(FontWeight::Bold),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Section::make('Rekening Kas / Bank Terhubung')
                ->visible(fn (ChartOfAccount $record) => $record->paymentAccounts()->exists())
                ->schema([
                    RepeatableEntry::make('paymentAccounts')
                        ->hiddenLabel()
                        ->schema([
                            TextEntry::make('name')->label('Nama'),
                            TextEntry::make('type')->label('Tipe')->badge(),
                            TextEntry::make('current_balance')->label('Saldo')->money('IDR'),
                        ])
                        ->columns(3),
                ])
                ->columnSpanFull(),

            Section::make('Mutasi Terakhir (15)')
                ->schema([
                    RepeatableEntry::make('recentLines')
                        ->hiddenLabel()
                        ->placeholder('Belum ada transaksi')
                        ->schema([
                            TextEntry::make('entry.entry_date')->label('Tanggal')->date('d M Y'),
                            TextEntry::make('entry.number')->label('No. Jurnal'),
                            TextEntry::make('entry.description')->label('Keterangan')->limit(40),
                            TextEntry::make('debit')->label('Debit')->money('IDR'),
                            TextEntry::make('credit')->label('Kredit')->money('IDR'),
                        ])
                        ->columns(5),
                ])
                ->columnSpanFull(),
        ]);
    }

    /** @return array{debit: float, credit: float} */
    private static function totals(ChartOfAccount $record): array
    {
        static $cache = [];

        return $cache[$record->id] ??= [
            'debit'  => (float) JournalLine::where('account_id', $record->id)->sum('debit'),
            'credit' => (float) JournalLine::where('account_id', $record->id)->sum('credit'),
        ];
    }
}