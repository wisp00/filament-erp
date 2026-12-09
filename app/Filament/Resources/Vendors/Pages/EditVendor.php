<?php

namespace App\Filament\Resources\Vendors\Pages;

use App\Filament\Resources\ProductionOrders\Actions\CompleteProductionAction;
use App\Filament\Resources\Vendors\VendorResource;
use App\Models\ProductionOrder;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVendor extends EditRecord
{
    protected static string $resource = VendorResource::class;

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

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
