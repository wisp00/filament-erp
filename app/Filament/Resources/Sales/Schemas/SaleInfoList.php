<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\ProductVariant;
use App\Models\Sale;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class SaleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Penjualan')
                ->schema([
                    TextEntry::make('sku')
                        ->label('No. Penjualan')
                        ->weight(FontWeight::Bold)
                        ->copyable(),

                    TextEntry::make('customer.name')->label('Pelanggan'),

                    TextEntry::make('employee.name')->label('Sales / PIC'),

                    TextEntry::make('order_date')->label('Tanggal Order')->date('d M Y'),

                    TextEntry::make('delivery_date')->label('Tanggal Kirim / Tempo')->date('d M Y'),

                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->formatStateUsing(fn (string $state) => match ($state) {
                            'draft'     => 'Draft',
                            'confirmed' => 'Dikonfirmasi',
                            'shipped'   => 'Dikirim',
                            'completed' => 'Selesai',
                            'canceled'  => 'Dibatalkan',
                            default     => $state,
                        })
                        ->color(fn (string $state) => match ($state) {
                            'draft'     => 'gray',
                            'confirmed' => 'info',
                            'shipped'   => 'warning',
                            'completed' => 'success',
                            'canceled'  => 'danger',
                            default     => 'gray',
                        }),

                    TextEntry::make('note')
                        ->label('Catatan')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Section::make('Tagihan')
                ->schema([
                    TextEntry::make('subtotal')->label('Subtotal')->money('IDR'),

                    TextEntry::make('discount')->label('Diskon')->money('IDR'),

                    TextEntry::make('shipping_fee')->label('Biaya Pengiriman')->money('IDR'),

                    TextEntry::make('total')
                        ->label('Total')
                        ->money('IDR')
                        ->weight(FontWeight::Bold),

                    TextEntry::make('amount_paid')->label('Sudah Dibayar')->money('IDR'),

                    TextEntry::make('outstanding')
                        ->label('Sisa Tagihan')
                        ->state(fn (Sale $record) => max(0, (float) $record->total - (float) $record->amount_paid))
                        ->money('IDR')
                        ->color(fn ($state) => $state > 0 ? 'danger' : 'success')
                        ->weight(FontWeight::Bold),

                    TextEntry::make('payment_status')
                        ->label('Status Bayar')
                        ->badge()
                        ->formatStateUsing(fn (string $state) => match ($state) {
                            'unpaid'  => 'Belum Lunas',
                            'partial' => 'Sebagian',
                            'paid'    => 'Lunas',
                            'giro'    => 'Giro',
                            default   => $state,
                        })
                        ->color(fn (string $state) => match ($state) {
                            'unpaid'  => 'danger',
                            'partial' => 'warning',
                            'paid'    => 'success',
                            default   => 'info',
                        }),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Tabs::make('Detail Penjualan')
                ->tabs([
                    Tab::make('Daftar Barang')->schema([
                        RepeatableEntry::make('items')
                            ->hiddenLabel()
                            ->placeholder('Belum ada barang')
                            ->schema([
                                TextEntry::make('product_variant_id')
                                    ->label('Produk / Varian')
                                    ->state(fn ($record) => self::variantLabel($record->product_variant_id))
                                    ->columnSpan(2),

                                TextEntry::make('quantity')->label('Qty'),

                                TextEntry::make('unit_price')->label('Harga Satuan')->money('IDR'),

                                TextEntry::make('discount')->label('Diskon')->money('IDR'),

                                TextEntry::make('line_total')->label('Subtotal')->money('IDR'),
                            ])  
                            ->columns(6),
                    ]),

                    Tab::make('Pembayaran')->schema([
                        RepeatableEntry::make('payments')
                            ->hiddenLabel()
                            ->placeholder('Belum ada pembayaran')
                            ->schema([
                                TextEntry::make('payment_date')->label('Tanggal')->date('d M Y'),

                                TextEntry::make('payment_type')
                                    ->label('Jenis')
                                    ->badge()
                                    ->formatStateUsing(fn (?string $state) => match ($state) {
                                        'dp'      => 'DP',
                                        'payment' => 'Pembayaran',
                                        'refund'  => 'Refund',
                                        default   => $state,
                                    })
                                    ->color(fn (?string $state) => match ($state) {
                                        'dp'     => 'info',
                                        'refund' => 'danger',
                                        default  => 'success',
                                    }),

                                TextEntry::make('paymentAccount.name')->label('Akun'),

                                TextEntry::make('payment_method')
                                    ->label('Metode')
                                    ->formatStateUsing(fn (?string $state) => match ($state) {
                                        'cash'          => 'Tunai',
                                        'bank_transfer' => 'Transfer Bank',
                                        'credit_card'   => 'Kartu Kredit',
                                        'ewallet'       => 'E-Wallet',
                                        'giro'          => 'Giro',
                                        default         => $state,
                                    }),

                                TextEntry::make('amount')->label('Jumlah')->money('IDR'),

                                TextEntry::make('reference')->label('No. Referensi')->placeholder('-'),

                                TextEntry::make('note')->label('Catatan')->placeholder('-'),
                            ])
                            ->columns(4),
                    ]),
                ])
                ->columnSpanFull(),
        ]);
    }

    private static function variantLabel(?int $variantId): string
    {
        $variant = ProductVariant::with('product')->find($variantId);

        return $variant
            ? "{$variant->product->name} · " . strtoupper($variant->size) . " / {$variant->color} ({$variant->sku})"
            : '-';
    }
}