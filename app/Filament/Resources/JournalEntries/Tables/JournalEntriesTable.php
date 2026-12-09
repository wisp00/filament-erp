<?php

namespace App\Filament\Resources\JournalEntries\Tables;

use App\Models\JournalEntry;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class JournalEntriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('reversal')->withSum('lines', 'debit'))
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('no')->label('No.')->rowIndex(),
                
                TextColumn::make('number')->label('No. Jurnal')->searchable(),

                TextColumn::make('entry_date')->label('Tanggal')->date('d M Y')->sortable(),

                TextColumn::make('description')->label('Keterangan')->limit(50)->searchable(),

                TextColumn::make('reference_type')
                    ->label('Sumber')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'purchase'         => 'Penerimaan Pembelian',
                        'purchase_payment' => 'Bayar Pembelian',
                        'sale'             => 'Penjualan',
                        'sale_payment'     => 'Pembayaran Penjualan',
                        null               => 'Manual',
                        default            => $state,
                    })
                    ->color(fn (?string $state) => $state === null ? 'info' : 'gray'),

                TextColumn::make('lines_sum_debit')
                    ->label('Total')
                    ->money('IDR')
                    ->alignEnd(),

                TextColumn::make('status')
                    ->badge()
                    ->state(fn (JournalEntry $r) => $r->reverses_entry_id ? 'Pembalik' : ($r->reversal ? 'Dibalik' : 'Aktif'))
                    ->color(fn (string $state) => match ($state) {
                        'Aktif'   => 'success',
                        'Dibalik' => 'danger',
                        default   => 'warning',
                    }),
            ])
            ->filters([
                SelectFilter::make('reference_type')
                    ->label('Sumber')
                    ->options([
                        'purchase'         => 'Penerimaan Pembelian',
                        'purchase_payment' => 'Bayar Pembelian',
                        'sale'             => 'Penjualan',
                        'sale_payment'     => 'Pembayaran Penjualan',
                    ]),
                Filter::make('manual')
                    ->label('Jurnal Manual Saja')
                    ->query(fn ($query) => $query->whereNull('reference_type'))
                    ->toggle(),
            ])
            ->recordActions([ViewAction::make()]);
    }
}