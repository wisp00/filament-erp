<?php

namespace App\Filament\Resources\ProductionOrders\Pages;

use App\Filament\Resources\ProductionOrders\Actions\CompleteProductionAction;
use App\Filament\Resources\ProductionOrders\ProductionOrderResource;
use App\Filament\Widgets\ProductionOrderMaterialsTable;
use App\Filament\Widgets\ProductionOrderProgress;
use App\Filament\Widgets\ProductionOrderWagesTable;
use App\Models\ProductionOrder;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProductionOrder extends EditRecord
{
    protected static string $resource = ProductionOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->color('info')
                ->icon('heroicon-o-arrow-left')
                ->url(static::getResource()::getUrl('index')),
        ];

        return [
            CompleteProductionAction::make(),
            DeleteAction::make()
                ->visible(fn (ProductionOrder $record) => $record->status !== 'completed'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [ProductionOrderProgress::class];
    }

    protected function getFooterWidgets(): array
    {
        return [
            ProductionOrderWagesTable::class,
            ProductionOrderMaterialsTable::class,
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterSave(): void
    {
        $this->dispatch('production-order-saved');
    }
}
