<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\Actions\FulfillSaleAction;
use App\Filament\Resources\Sales\SaleResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSale extends ViewRecord
{
    protected static string $resource = SaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            FulfillSaleAction::make(),
            Action::make('print_invoice')
                ->label('Print Invoice')
                ->icon('heroicon-o-printer')
                ->color('info')
            // Notice we use $this->record instead of passing $record in a closure here
                ->url(fn () => route('sales.invoice', $this->record))
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }

    public function getTitle(): string
    {
        $sku = $this->record?->sku;

        return $sku
        ? "{$sku}"
        : parent::getTitle();
    }
}
