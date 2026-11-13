<?php

namespace App\Filament\Resources\OperationalExpenses\Pages;

use App\Filament\Resources\OperationalExpenses\OperationalExpenseResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOperationalExpense extends ViewRecord
{
    protected static string $resource = OperationalExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->color('info')
                ->icon('heroicon-o-arrow-left')
                ->url(static::getResource()::getUrl('index')),
            EditAction::make()
            ];
    }
}