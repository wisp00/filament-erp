<?php

namespace App\Filament\Resources\Purchases\Actions;

use App\Models\Purchase;
use App\Services\ReceivePurchase;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use RuntimeException;

class ReceivePurchaseAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'receivePurchase';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Terima Barang')
            ->icon('heroicon-o-inbox-arrow-down')
            ->color('success')
            ->visible(fn (Purchase $record) => in_array($record->status, ['draft', 'ordered']))
            ->requiresConfirmation()
            ->modalHeading('Terima barang?')
            ->modalDescription('Stok bahan akan bertambah sesuai item pembelian dan item dikunci. Pastikan perubahan sudah disimpan.')
            ->action(function (Purchase $record, $livewire): void {
                try {
                    app(ReceivePurchase::class)->handle($record);
                } catch (RuntimeException $e) {
                    Notification::make()->danger()->title($e->getMessage())->send();

                    return;
                }

                Notification::make()->success()->title('Barang diterima, stok bahan bertambah')->send();

                if (method_exists($livewire, 'refreshFormData')) {
                    $livewire->refreshFormData(['status']);
                }
            });
    }
}
