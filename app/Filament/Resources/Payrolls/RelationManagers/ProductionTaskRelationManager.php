<?php

namespace App\Filament\Resources\Payrolls\RelationManagers;

use App\Filament\Resources\Payrolls\Schemas\PayrollForm;
use App\Support\ChartPeriod;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\CheckboxList;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ProductionTaskRelationManager extends RelationManager
{
    protected static string $relationship = 'productionTasks';

    protected static ?string $title = 'Tugas Produksi (Upah Borongan)';

    public function table(Table $table): Table
    {
        $rupiah = fn ($state) => ChartPeriod::rupiah($state);

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('productionOrder')->orderBy('task_date')->orderBy('id'))
            ->columns([
                TextColumn::make('productionOrder.order_number')
                    ->label('No. Order')
                    ->formatStateUsing(fn ($state) => 'PO-' . str_pad((string) $state, 4, '0', STR_PAD_LEFT)),

                TextColumn::make('task_type')
                    ->label('Jenis Tugas')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'Potong'    => 'info',
                        'Jahit'     => 'warning',
                        'Finishing' => 'primary',
                        default     => 'gray',
                    }),

                TextColumn::make('task_date')->label('Tanggal')->date('d M Y'),

                TextColumn::make('quantity')->label('Qty')->numeric()->alignEnd(),

                TextColumn::make('rate')->label('Tarif')->formatStateUsing($rupiah)->alignEnd(),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing($rupiah)
                    ->alignEnd()
                    ->summarize(Sum::make()->label('Total upah')->formatStateUsing($rupiah)),
            ])
            ->headerActions([
                Action::make('pullUnpaid')
                    ->label('Tarik Tugas Belum Dibayar')
                    ->icon('heroicon-m-arrow-down-tray')
                    ->visible(fn () => ! $this->isReadOnly())
                    ->modalHeading('Tarik tugas belum dibayar')
                    ->modalDescription('Tugas milik karyawan ini yang belum masuk slip gaji, sampai akhir periode slip.')
                    ->modalSubmitActionLabel('Tarik ke slip gaji')
                    ->schema([
                        CheckboxList::make('task_ids')
                            ->label('Tugas')
                            ->options(fn () => $this->unpaidOptions())
                            ->default(fn () => array_keys($this->unpaidOptions()))
                            ->bulkToggleable()
                            ->columns(1)
                            ->required()
                            ->helperText(fn () => $this->unpaidOptions() === [] ? 'Tidak ada tugas yang belum dibayar.' : null),
                    ])
                    ->action(function (array $data) {
                        $count = $this->getOwnerRecord()->attachTasks($data['task_ids']);

                        $this->afterChange("{$count} tugas ditarik ke slip gaji");
                    }),
            ])
            ->recordActions([
                Action::make('detach')
                    ->label('Lepas dari Slip Gaji')
                    ->icon('heroicon-m-arrow-uturn-left')
                    ->color('danger')
                    ->visible(fn () => ! $this->isReadOnly())
                    ->requiresConfirmation()
                    ->modalDescription('Tugas kembali menjadi "belum dibayar" dan total slip gaji dihitung ulang.')
                    ->action(function (Model $record) {
                        $this->getOwnerRecord()->detachTasks([$record->getKey()]);

                        $this->afterChange('Tugas dilepas dari slip gaji');
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('detachSelected')
                        ->label('Lepas yang dipilih')
                        ->icon('heroicon-m-arrow-uturn-left')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records) {
                            $count = $this->getOwnerRecord()->detachTasks($records->modelKeys());

                            $this->afterChange("{$count} tugas dilepas dari slip gaji");
                        }),
                ])->visible(fn () => ! $this->isReadOnly()),
            ])
            ->paginated(false)
            ->emptyStateHeading('Belum ada tugas produksi di slip gaji ini')
            ->emptyStateDescription('Gunakan "Tarik Tugas Belum Dibayar" untuk memasukkan upah borongan.');
    }

    /** @return array<int, string> */
    protected function unpaidOptions(): array
    {
        $payroll = $this->getOwnerRecord();

        return PayrollForm::taskOptions((int) $payroll->employee_id, $payroll->period);
    }

    protected function afterChange(string $message): void
    {
        Notification::make()->title($message)->success()->send();

        $this->dispatch('payroll-tasks-changed');
    }
}