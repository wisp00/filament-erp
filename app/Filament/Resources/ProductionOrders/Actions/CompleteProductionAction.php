<?php

namespace App\Filament\Resources\ProductionOrders\Actions;

use App\Models\ProductionOrder;
use App\Services\CompleteProduction;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use RuntimeException;

class CompleteProductionAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'completeProduction';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Selesaikan Produksi')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->visible(fn (ProductionOrder $record) => ! in_array($record->status, ['completed', 'canceled']))
            ->requiresConfirmation()
            ->modalHeading('Selesaikan produksi?')
            ->modalDescription('Stok bahan dikurangi, stok barang jadi ditambah, dan biaya produksi dikunci. Pastikan perubahan sudah disimpan.')
            ->action(function (ProductionOrder $record, $livewire): void {
                try {
                    app(CompleteProduction::class)->handle($record);
                } catch (RuntimeException $e) {
                    Notification::make()->danger()->title($e->getMessage())->send();

                    return;
                }

                Notification::make()->success()->title('Produksi selesai')->send();

                if (method_exists($livewire, 'refreshFormData')) {
                    $livewire->refreshFormData(['status', 'actual_finish_date']);
                }
            });
    }
}
