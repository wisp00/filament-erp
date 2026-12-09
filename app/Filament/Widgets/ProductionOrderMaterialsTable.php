<?php

namespace App\Filament\Widgets;

use App\Models\ProductionOrder;
use App\Support\ChartPeriod;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\On;

class ProductionOrderMaterialsTable extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = 'full';

    public ?Model $record = null;

    #[On('production-order-saved')]
    public function refreshRecord(): void
    {
        $this->record?->refresh();
    }

    public function table(Table $table): Table
    {
        $rupiah = fn ($state) => ChartPeriod::rupiah($state);
        $qty = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');

        return $table
            ->heading('Pemakaian Bahan: Rencana vs Aktual')
            ->query(fn (): Builder => ($this->record ?? new ProductionOrder)
                ->materialUsages()
                ->getQuery()
                ->with('material'))
            ->columns([
                TextColumn::make('material.name')->label('Bahan'),

                TextColumn::make('planned_quantity')
                    ->label('Rencana')
                    ->formatStateUsing(fn ($state, $record) => $qty($state) . ' ' . $record->material?->uom)
                    ->alignEnd(),

                TextColumn::make('actual_quantity')
                    ->label('Aktual')
                    ->formatStateUsing(fn ($state, $record) => $qty($state) . ' ' . $record->material?->uom)
                    ->alignEnd(),

                TextColumn::make('variance')
                    ->label('Selisih')
                    ->state(fn ($record) => (float) $record->actual_quantity > 0
                        ? (float) $record->actual_quantity - (float) $record->planned_quantity
                        : null)
                    ->placeholder('-')
                    ->formatStateUsing(fn ($state, $record) => ($state > 0 ? '+' : '') . $qty($state) . ' ' . $record->material?->uom)
                    ->color(fn ($state) => match (true) {
                        $state === null => 'gray',
                        $state > 0      => 'danger',    // used more than planned
                        $state < 0      => 'success',   // saved material
                        default         => 'gray',
                    })
                    ->alignEnd(),

                TextColumn::make('unit_cost')->label('Harga Satuan')->formatStateUsing($rupiah)->alignEnd(),

                TextColumn::make('actual_cost')
                    ->label('Biaya Aktual')
                    ->state(fn ($record) => (float) $record->actual_quantity * (float) $record->unit_cost)
                    ->formatStateUsing($rupiah)
                    ->alignEnd()
                    ->weight('bold'),
            ])
            ->paginated(false)
            ->emptyStateHeading('Belum ada bahan baku di order ini');
    }
}