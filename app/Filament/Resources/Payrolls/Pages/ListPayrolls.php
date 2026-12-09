<?php

namespace App\Filament\Resources\Payrolls\Pages;

use App\Filament\Resources\Payrolls\PayrollResource;
use App\Filament\Widgets\PayrollStatsOverview;
use App\Filament\Widgets\UnpaidProductionWagesTable;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPayrolls extends ListRecords
{
    protected static string $resource = PayrollResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            PayrollStatsOverview::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            UnpaidProductionWagesTable::class,
        ];
    }
}
