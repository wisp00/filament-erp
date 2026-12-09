<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\Purchases\Actions\ReceivePurchaseAction;
use App\Filament\Resources\Purchases\PurchaseResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPurchases extends ViewRecord
{
    protected static string $resource = PurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ReceivePurchaseAction::make(),
            Action::make('back')
                ->label('Kembali')
                ->color('info')
                ->icon('heroicon-o-arrow-left')
                ->url(static::getResource()::getUrl('index')),
            EditAction::make(),
        ];  
    }

    public function getTitle(): string
    {
        $purchase_number = $this->record?->purchase_number;
        return $purchase_number
        ? "{$purchase_number}"
        : parent::getTitle();
    }
}