<?php

namespace App\Filament\Resources\Sales\Tables;

use App\Models\Sale;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'DESC')
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('sku')->sortable()->label('SKU'),
                TextColumn::make('customer.name')->sortable()->searchable()->label('Nama Pelanggan'),
                TextColumn::make('employee.name')->label('Karyawan'),
                TextColumn::make('order_date')
                    ->date('d/m/Y')->label('Tanggal Pembelian'),
                TextColumn::make('delivery_date')
                    ->date('d/m/Y')->label('Tanggal Tempo'),
                TextColumn::make('status')->sortable(),
                TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'partial' => 'info',
                        'unpaid' => 'danger',
                    })
                    ->sortable()->label('Status Pembayaran'),
                TextColumn::make('subtotal')
                    ->money('IDR')->label('Subtotal Barang'),
                TextColumn::make('discount')
                    ->money('IDR')->label('Diskon'),
                TextColumn::make('shipping_fee')
                    ->money('IDR')->label('Biaya Pengiriman'),
                TextColumn::make('total')
                    ->money('IDR')->label('Total Transaksi'),
                TextColumn::make('amount_paid')
                    ->money('IDR')->label('Jumlah dibayar'),
                TextColumn::make('note')->label('Catatan'),
            ])
            ->filters([
                //
            ])
            ->Actions([
                Action::make('print_invoice')
                    ->label('Print Invoice')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn (Sale $record) => route('sales.invoice', $record))
                    ->openUrlInNewTab(),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
