<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\ProductionOrders\Actions\CompleteProductionAction;
use App\Filament\Resources\Sales\SaleResource;
use App\Filament\Resources\Sales\Aactions\FulfillSaleAction;
use App\Models\Sale;
use Filament\Actions\Action;
use App\Services\FulfillSale;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSale extends EditRecord
{
    protected static string $resource = SaleResource::class;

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
        FulfillSaleAction::make(),
        DeleteAction::make()
            ->visible(fn (Sale $record) => ! in_array($record->status, ['shipped', 'completed'])),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
