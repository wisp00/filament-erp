<?php

namespace App\Filament\Resources\Purchases\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PurchasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('purchase_number')->label('Nomor Pembelian')->searchable()->sortable(),
                TextColumn::make('vendor.name')->label('Vendor')->searchable()->sortable(),
                TextColumn::make('vendor_invoice_number')->label('No Resi Vendor'),
                TextColumn::make('purchase_date')
                    ->date('d/m/Y')->label('Tanggal Transaksi')->sortable(),
                TextColumn::make('due_date')
                    ->date('d/m/Y')->label('Tanggal Tempo')->sortable(),
                TextColumn::make('subtotal')
                    ->money('IDR')->label('Subtotal'),
                TextColumn::make('discount')
                    ->money('IDR')->label('Diskon'),
                TextColumn::make('status')->badge()->sortable()
                    ->color(fn (string $state) => match ($state) {
                        'Draft' => 'gray',
                        'Dipesan' => 'amber',
                        'Dikirim' => 'info',
                        'Diterima' => 'success',
                        'Dibatalkan' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('payment_status')->label('Status Pembayaran')->badge()->sortable()
                    ->color(fn (string $state) => match ($state) {
                        'Belum Bayar' => 'danger',
                        'Sebagian' => 'info',
                        'Lunas' => 'success',
                        default => 'info',
                    }),
                TextColumn::make('shipping_cost')
                    ->money('IDR')
                    ->numeric()->label('Biaya Pengiriman'),
                TextColumn::make('tax')
                    ->money('IDR')
                    ->numeric()->label('Pajak'),
                TextColumn::make('total')
                    ->money('IDR')
                    ->numeric()->label('Total Transaksi'),
                TextColumn::make('amount_paid')
                    ->money('IDR')
                    ->numeric()->label('Total Dibayar'),
                TextColumn::make('note')->label('Catatan'),
                TextColumn::make('creator.name')
                    ->label('Dibuat Oleh') // "Created By"
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('vendor.name')
                    ->label('Filter Supplier')
                    ->relationship('vendor', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'Draft' => 'Draft',
                        'Dipesan' => 'Dipesan',
                        'Dikirim' => 'Dikirim',
                        'Diterima' => 'Diterima',
                        'Dibatalkan' => 'Dibatalkan',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
