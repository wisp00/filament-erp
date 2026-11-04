<?php

namespace App\Filament\Resources\Sales\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku'),
                TextColumn::make('customer', 'name'),
                TextColumn::make('employee', 'name'),
                TextColumn::make('order_date')
                ->date('d/m/Y'),
                TextColumn::make('delivery_Date')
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
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
