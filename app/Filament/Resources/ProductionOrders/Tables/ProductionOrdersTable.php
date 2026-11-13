<?php

namespace App\Filament\Resources\ProductionOrders\Tables;

use App\Filament\Resources\ProductionOrders\Actions\CompleteProductionAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductionOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('order_number', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('No.')
                    ->formatStateUsing(fn ($state) => "PO-{$state}")
                    ->searchable()
                    ->sortable(),

                TextColumn::make('product.name')
                    ->label('Produk')
                    ->searchable(),

                TextColumn::make('sale.sku')
                    ->label('Pesanan')
                    ->placeholder('Stok'),

                TextColumn::make('planned_quantity')
                    ->label('Target')
                    ->numeric(),

                TextColumn::make('outputs_sum_quantity')
                    ->label('Hasil Bagus')
                    ->sum('outputs', 'quantity')
                    ->default(0)
                    ->numeric(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'cutting', 'sewing', 'finishing' => 'warning',
                        'completed' => 'success',
                        'canceled' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('estimated_finish_date')
                    ->label('Estimasi Selesai')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'planned'   => 'Planned',
                    'cutting'   => 'Cutting',
                    'sewing'    => 'Sewing',
                    'finishing' => 'Finishing',
                    'completed' => 'Completed',
                    'canceled'  => 'Canceled',
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                ->color('info'),
                CompleteProductionAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}