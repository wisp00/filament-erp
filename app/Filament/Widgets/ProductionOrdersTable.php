<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ProductionOrders\ProductionOrderResource;
use App\Models\ProductionOrder;
use App\Support\ChartPeriod;
use App\Support\ProductionStages;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ProductionOrdersTable extends TableWidget
{
    protected static ?int $sort = 11;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Order Produksi Berjalan')
            ->query(fn (): Builder => ProductionOrder::query()
                ->with(['product', 'sale.customer'])
                ->whereIn('status', ProductionStages::activeValues())
                ->orderBy('estimated_finish_date'))
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Order')
                    ->formatStateUsing(fn ($state) => 'PO-' . str_pad((string) $state, 4, '0', STR_PAD_LEFT))
                    ->searchable(),

                TextColumn::make('product.name')->label('Produk'),

                TextColumn::make('sale.customer.name')->label('Pelanggan')->placeholder('-'),

                TextColumn::make('status')
                    ->label('Tahap')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ProductionStages::label($state))
                    ->color(fn (string $state) => ProductionStages::color($state)),


                TextColumn::make('planned_quantity')->label('Target')->numeric()->suffix(' pcs')->alignEnd(),

                TextColumn::make('start_date')->label('Mulai')->date('d M Y'),

                TextColumn::make('estimated_finish_date')
                    ->label('Estimasi Selesai')
                    ->date('d M Y')
                    ->badge()
                    ->color(function (ProductionOrder $record): string {
                        $due = Carbon::parse($record->estimated_finish_date)->toDateString();
                        $today = now(ChartPeriod::TZ);

                        return match (true) {
                            $due < $today->toDateString()                      => 'danger',
                            $due <= $today->copy()->addDays(3)->toDateString() => 'warning',
                            default                                            => 'gray',
                        };
                    }),

                TextColumn::make('days_late')
                    ->label('Keterlambatan')
                    ->state(function (ProductionOrder $record): string {
                        $due = Carbon::parse($record->estimated_finish_date)->startOfDay();
                        $today = Carbon::parse(now(ChartPeriod::TZ)->toDateString());

                        return $due->lt($today) ? $due->diffInDays($today) . ' hari' : '-';
                    })
                    ->color(fn (string $state) => $state === '-' ? 'gray' : 'danger'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Tahap')
                    ->options(collect(ProductionStages::ACTIVE)->mapWithKeys(fn ($s) => [$s => ProductionStages::LABELS[$s]])->all())
                    ->query(fn (Builder $query, array $data) => filled($data['value'] ?? null)
                        ? $query->whereIn('status', ProductionStages::values($data['value']))
                        : $query),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Buka')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (ProductionOrder $record) => ProductionOrderResource::getUrl('edit', ['record' => $record])),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Tidak ada order produksi berjalan');
    }
}