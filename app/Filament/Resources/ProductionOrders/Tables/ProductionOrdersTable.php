<?php

namespace App\Filament\Resources\ProductionOrders\Tables;

use App\Filament\Resources\ProductionOrders\Actions\CompleteProductionAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class ProductionOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('order_number', 'desc')
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex(),
                    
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
                    ->label('Target Produksi')
                    ->numeric(),

                TextColumn::make('outputs_sum_quantity')
                    ->label('Hasil Bagus')
                    ->sum('outputs', 'quantity')
                    ->default(0)
                    ->numeric(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'cutting', 'sewing', 'finishing', 'Jahit', 'Potong', 'Finishing' => 'warning',
                        'completed','Selesai' => 'success',
                        'canceled', 'Dibatalkan'=> 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('estimated_finish_date')
                    ->label('Estimasi Selesai')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'Draft'   => 'Draft',
                    'Potong'   => 'Potong',
                    'Jahit'    => 'Jahit',
                    'Finishing' => 'Finishing',
                    'Selesai' => 'Selesai',
                    'Canceled'  => 'Canceled',
                ])
                    ->multiple()
                    ->preload(),
                    
                SelectFilter::make('product_id')
                    ->label('Produk')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('has_sale')
                    ->label('Tipe Produksi')
                    ->placeholder('Semua')
                    ->trueLabel('Pesanan Penjualan (SO)')
                    ->falseLabel('Produksi Stok')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('sale_id'),
                        false: fn (Builder $query) => $query->whereNull('sale_id'),
                    ),
                Filter::make('estimated_finish_date')
                    ->label('Estimasi Selesai')
                    ->form([
                        DatePicker::make('from')->label('Dari Tanggal'),
                        DatePicker::make('until')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $q, $date) => $q->whereDate('estimated_finish_date', '>=', $date),
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $q, $date) => $q->whereDate('estimated_finish_date', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from'] ?? null) {
                            $indicators[] = 'Estimasi mulai: ' . $data['from'];
                        }
                        if ($data['until'] ?? null) {
                            $indicators[] = 'Estimasi sampai: ' . $data['until'];
                        }
                        return $indicators;
                    }),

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