<?php

namespace App\Filament\Resources\Sales\Actions;

use App\Models\Sale;
use App\Services\FulfillSale;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use RuntimeException;

class FulfillSaleAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'fulfillSale';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Kirim / Serahkan Barang')
            ->icon('heroicon-o-truck')
            ->color('success')
            ->visible(fn (Sale $record) => in_array($record->status, ['draft', 'confirmed']))
            ->requiresConfirmation()
            ->modalHeading('Kirim barang?')
            ->modalDescription('Stok produk akan berkurang sesuai item dan item dikunci. Pastikan perubahan sudah disimpan.')
            ->action(function (Sale $record, $livewire): void {
                try {
                    app(FulfillSale::class)->handle($record);
                } catch (RuntimeException $e) {
                    Notification::make()->danger()->title($e->getMessage())->send();

                    return;
                }

                Notification::make()->success()->title('Barang dikirim, stok produk berkurang')->send();

                if (method_exists($livewire, 'refreshFormData')) {
                    $livewire->refreshFormData(['status']);
                }
            });
    }
}
