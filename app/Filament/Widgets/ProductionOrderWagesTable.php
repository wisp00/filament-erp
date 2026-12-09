<?php

namespace App\Filament\Widgets;

use App\Models\ProductionTask;
use App\Support\ChartPeriod;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\On;

class ProductionOrderWagesTable extends TableWidget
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

        return $table
            ->heading('Upah Produksi per Karyawan')
            ->description('Tugas yang sudah masuk slip gaji terkunci di tab "Tugas & Upah".')
            ->query(fn (): Builder => ProductionTask::query()
                ->fromSub(
                    ProductionTask::query()
                        ->where('production_order_id', $this->record?->getKey())
                        ->selectRaw('MIN(id) as id, employee_id, COUNT(*) as tasks_count, COALESCE(SUM(quantity), 0) as total_qty, COALESCE(SUM(total_amount), 0) as total_amount, COALESCE(SUM(CASE WHEN payroll_id IS NULL THEN total_amount ELSE 0 END), 0) as unpaid_amount')
                        ->groupBy('employee_id'),
                    'production_tasks',
                )
                ->with('employee'))
            ->columns([
                TextColumn::make('employee.name')->label('Karyawan'),

                TextColumn::make('tasks_count')->label('Tugas')->numeric()->alignEnd(),

                TextColumn::make('total_qty')->label('Total Qty')->numeric()->suffix(' pcs')->alignEnd(),

                TextColumn::make('total_amount')
                    ->label('Total Upah')
                    ->formatStateUsing($rupiah)
                    ->alignEnd()
                    ->weight('bold'),

                TextColumn::make('paid_amount')
                    ->label('Sudah Dibayar')
                    ->state(fn ($record) => (float) $record->total_amount - (float) $record->unpaid_amount)
                    ->formatStateUsing($rupiah)
                    ->alignEnd()
                    ->color('success'),

                TextColumn::make('unpaid_amount')
                    ->label('Belum Dibayar')
                    ->formatStateUsing($rupiah)
                    ->alignEnd()
                    ->color(fn ($state) => (float) $state > 0 ? 'warning' : 'gray'),
            ])
            ->defaultSort('total_amount', 'desc')
            ->paginated(false)
            ->emptyStateHeading('Belum ada tugas karyawan di order ini');
    }
}
