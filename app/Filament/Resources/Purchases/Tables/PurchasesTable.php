<?php

namespace App\Filament\Resources\Purchases\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PurchasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('purchase_number'),
                TextColumn::make('vendor.name'),
                TextColumn::make('vendor_invoice_number'),
                TextColumn::make('purchase_date')
                ->date('d/m/Y'),
                TextColumn::make('due_date')
                ->date('d/m/Y'),
                TextColumn::make('subtotal'),
                TextColumn::make('discount'),
                TextColumn::make('status'),
                TextColumn::make('payment_status'),
                TextColumn::make('shipping_cost'),
                TextColumn::make('tax'),
                TextColumn::make('total'),
                TextColumn::make('amount_paid'),
                TextColumn::make('note'),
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
                        'pending' => 'Pending',
                        'processing' => 'Diproses',
                        'completed' => 'Selesai',
                    ]),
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
