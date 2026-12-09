<?php

namespace App\Filament\Resources\Payrolls\Pages;

use App\Filament\Resources\Payrolls\PayrollResource;
use App\Models\Payroll;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\On;

class EditPayroll extends EditRecord
{
    protected static string $resource = PayrollResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->color('info')
                ->icon('heroicon-o-arrow-left')
                ->url(static::getResource()::getUrl('index')),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['task_ids'] = $this->record->productionTasks()->pluck('id')->all();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var Payroll $record */
        return $record->updateWithTasks($data, (array) ($this->data['task_ids'] ?? []));
    }

    /** Fired by the relation manager after it attaches/detaches tasks. */
    #[On('payroll-tasks-changed')]
    public function syncAfterTaskChange(): void
    {
        $this->record->refresh();

        $this->data['production_wages'] = (float) $this->record->production_wages;
        $this->data['total_paid'] = (float) $this->record->total_paid;
        $this->data['task_ids'] = $this->record->productionTasks()->pluck('id')->all();
    }
}
