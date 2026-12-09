<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\SaleResource;
use App\Models\ProductVariant;
use App\Services\FulfillSale;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use RuntimeException;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;

    /** If goods ship now, refuse to save a sale that can't be fulfilled. */
    protected function beforeCreate(): void
    {
        if (! ($this->data['ship_now'] ?? false)) {
            return;
        }

        foreach ($this->data['items'] ?? [] as $item) {
            $variant = ProductVariant::find($item['product_variant_id'] ?? null);

            if ($variant && $variant->current_stock < (int) $item['quantity']) {
                Notification::make()
                    ->danger()
                    ->title("Stok {$variant->sku} tidak cukup (sisa {$variant->current_stock}, butuh {$item['quantity']}). Matikan opsi kirim langsung jika masih harus diproduksi.")
                    ->persistent()
                    ->send();

                $this->halt();
            }
        }
    }

    protected function afterCreate(): void
    {
        if (! ($this->data['ship_now'] ?? false)) {
            return;
        }

        try {
            app(FulfillSale::class)->handle($this->record);
        } catch (RuntimeException $e) {
            Notification::make()->danger()->title($e->getMessage())->persistent()->send();

            return;
        }

        Notification::make()->success()->title('Barang dikirim, stok produk berkurang')->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
