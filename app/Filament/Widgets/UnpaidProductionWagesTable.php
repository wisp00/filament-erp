<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Payrolls\PayrollResource;
use App\Models\ProductionTask;
use App\Support\ChartPeriod;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class UnpaidProductionWagesTable extends TableWidget
{
    protected static ?int $sort = 14;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Rekap Upah Produksi Belum Dibayar')
            ->query(fn (): Builder => ProductionTask::query()
                ->fromSub(
                    ProductionTask::query()
                        ->whereNull('payroll_id')
                        ->selectRaw('MIN(id) as id, employee_id, COUNT(*) as tasks_count, COALESCE(SUM(quantity), 0) as total_qty, COALESCE(SUM(total_amount), 0) as total_unpaid, MIN(task_date) as oldest_task_date')
                        ->groupBy('employee_id'),
                    'production_tasks',
                )
                ->with('employee'))
            ->columns([
                TextColumn::make('employee.name')
                    ->label('Karyawan')
                    ->searchable(),

                TextColumn::make('tasks_count')
                    ->label('Jumlah Tugas')
                    ->numeric()
                    ->alignEnd()
                    ->sortable(),

                TextColumn::make('total_qty')
                    ->label('Total Qty')
                    ->numeric()
                    ->suffix(' pcs')
                    ->alignEnd()
                    ->sortable(),

                TextColumn::make('oldest_task_date')
                    ->label('Tugas Terlama')
                    ->date('d M Y'),

                TextColumn::make('total_unpaid')
                    ->label('Total Upah')
                    ->formatStateUsing(fn ($state) => ChartPeriod::rupiah($state))
                    ->alignEnd()
                    ->weight('bold')
                    ->sortable(),
            ])
            ->defaultSort('total_unpaid', 'desc')
            ->recordActions([
                Action::make('createPayroll')
                    ->label('Buat Slip Gaji')
                    ->icon('heroicon-m-document-plus')
                    ->url(fn (ProductionTask $record) => PayrollResource::getUrl('create', ['employee_id' => $record->employee_id])),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Semua upah produksi sudah dibayar');
    }
}
