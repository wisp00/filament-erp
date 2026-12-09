<?php

namespace App\Filament\Resources\Payrolls\Pages;

use App\Filament\Resources\Payrolls\PayrollResource;
use App\Filament\Resources\Payrolls\Schemas\PayrollForm;
use App\Models\Employee;
use App\Models\Payroll;
use App\Support\ChartPeriod;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePayroll extends CreateRecord
{
    protected static string $resource = PayrollResource::class;

    public function mount(): void
    {
        parent::mount();

        $employeeId = (int) request()->query('employee_id');

        if ($employeeId > 0 && Employee::query()->whereKey($employeeId)->exists()) {
            $this->data = array_merge(
                (array) $this->data,
                PayrollForm::defaultsFor($employeeId, now(ChartPeriod::TZ)->format('Y-m')),
            );
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        $data['created_by'] ??= auth()->id();

        return Payroll::createWithTasks($data, (array) ($this->data['task_ids'] ?? []));
    }
}
