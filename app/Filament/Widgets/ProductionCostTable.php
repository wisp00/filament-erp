<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ProductionOrders\ProductionOrderResource;
use App\Models\ProductionOrder;
use App\Support\ChartPeriod;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ProductionCostTable extends TableWidget
{
    protected static ?int $sort = 12;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $rupiah = fn ($state) => ChartPeriod::rupiah($state);

        return $table
            ->heading('Biaya Produksi (Order Selesai)')
            ->query(fn (): Builder => ProductionOrder::query()
                ->join('production_costs', 'production_costs.production_order_id', '=', 'production_orders.id')
                ->where('production_orders.status', 'completed')
                ->with('product')
                ->withSum('outputs', 'quantity')
                ->select(
                    'production_orders.*',
                    'production_costs.material_cost',
                    'production_costs.labor_cost',
                    'production_costs.total_cost',
                    'production_costs.cost_per_unit',
                )
                ->orderByDesc('production_orders.actual_finish_date'))
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Order')
                    ->formatStateUsing(fn ($state) => 'PO-' . str_pad((string) $state, 4, '0', STR_PAD_LEFT))
                    ->searchable(),

                TextColumn::make('product.name')->label('Produk'),

                TextColumn::make('actual_finish_date')->label('Selesai')->date('d M Y'),

                TextColumn::make('outputs_sum_quantity')->label('Pcs Bagus')->numeric()->alignEnd(),

                TextColumn::make('material_cost')->label('Bahan')->formatStateUsing($rupiah)->alignEnd(),

                TextColumn::make('labor_cost')->label('Upah')->formatStateUsing($rupiah)->alignEnd(),

                TextColumn::make('total_cost')->label('Total Biaya')->formatStateUsing($rupiah)->alignEnd()->sortable(),

                TextColumn::make('cost_per_unit')
                    ->label('Biaya / Pcs')
                    ->formatStateUsing($rupiah)
                    ->alignEnd()
                    ->weight('bold')
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Buka')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (ProductionOrder $record) => ProductionOrderResource::getUrl('edit', ['record' => $record])),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Belum ada order produksi yang selesai');
    }
}