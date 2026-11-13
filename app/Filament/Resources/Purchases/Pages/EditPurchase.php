<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\ProductionOrders\Actions\CompleteProductionAction;
use App\Filament\Resources\Purchases\Actions\ReceivePurchaseAction;
use App\Filament\Resources\Purchases\PurchaseResource;
use App\Models\ProductionOrder;
use App\Models\Purchase;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPurchase extends EditRecord
{
    protected static string $resource = PurchaseResource::class;
    // EditPurchase.php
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
        DeleteAction::make()
        ];
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
