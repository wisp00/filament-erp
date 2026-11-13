<?php

namespace App\Filament\Resources\Sales\Tables;

use App\Models\Sale;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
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
            ->columns([
                TextColumn::make('sku'),
                TextColumn::make('customer.name'),
                TextColumn::make('employee.name'),
                TextColumn::make('order_date')
                ->date('d/m/Y'),
                TextColumn::make('delivery_date')
                ->date('d/m/Y'),
                TextColumn::make('status'),
                TextColumn::make('payment_status'),
                TextColumn::make('subtotal')
                ->money('IDR'),
                TextColumn::make('discount')
                ->money('IDR'),
                TextColumn::make('shipping_fee')
                ->money('IDR'),
                TextColumn::make('total')
                ->money('IDR'),
                TextColumn::make('amount_paid')
                ->money('IDR'),
                TextColumn::make('note'),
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
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
