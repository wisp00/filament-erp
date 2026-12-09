<?php

namespace App\Filament\Resources\Purchases\Schemas;

use App\Models\Purchase;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class PurchaseInfoList
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Pembelian')
                ->schema([
                    TextEntry::make('purchase_number')
                        ->label('No. Pembelian')
                        ->weight(FontWeight::Bold)
                        ->copyable(),

                    TextEntry::make('vendor.name')->label('Vendor'),
                    TextEntry::make('vendor_invoice_number')->label('Invoice')->placeholder('-'),
                    TextEntry::make('purchase_date')->label('Tanggal Pembelian')->date('d M Y'),
                    TextEntry::make('due_date')->label('Tanggal Kirim / Tempo')->date('d M Y'),

                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->formatStateUsing(fn (string $state) => match ($state) {
                            'Draft'    => 'Draft',
                            'Dipesan'  => 'Dipesan',
                            'Dikirim' => 'Dikirim',
                            'Diterima' => 'Diterima',
                            'Dibatalkan' => 'Dibatalkan',
                            default     => $state,
                        })
                        ->color(fn (string $state) => match ($state) {
                            'Draft'    => 'gray',
                            'Dipesan'  => 'amber',
                            'Dikirim' => 'info',
                            'Diterima' => 'success',
                            'Dibatalkan' => 'danger',
                            default     => 'gray',
                        }),
                    
                    TextEntry::make('note')
                        ->label('Catatan')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ])->columns(3)->columnSpanFull(),

            Section::make('Tagihan')->schema([
                TextEntry::make('subtotal')->label('Sub Total')->money('IDR'),
                TextEntry::make('discount')->label('Diskon')->money('IDR'),
                TextEntry::make('shipping_cost')->label('Ongkir')->money('IDR'),
                TextEntry::make('tax')->label('Pajak')->money('IDR'),
                TextEntry::make('total')->label('Total')->money('IDR')->weight(FontWeight::Bold),
                TextEntry::make('outstanding')->label('Sisa Tagihan')->money('IDR')
                    ->state(fn (Purchase $record) => max(0, (float) $record->total - (float) $record->amount_paid))
                    ->color(fn ($state) => $state > 0 ? 'danger' : 'success')
                    ->weight(FontWeight::Bold),
                TextEntry::make('amount_paid')->label('Total Dibayar')->money('IDR'),
                TextEntry::make('payment_status')->label('Status Bayar')->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'Belum Bayar'  => 'Belum Lunas',
                        'Sebagian' => 'Sebagian',
                        'Lunas'    => 'Lunas',
                        'Giro'    => 'Giro',
                        default   => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Belum Bayar'  => 'danger',
                        'Sebagian' => 'warning',
                        'Lunas'    => 'success',
                        'Giro' => 'info',
                        default   => 'info',
                    }),
            ])->columns(3)->columnSpanFull(),

            Section::make('Detail Pembelian')->schema([
                RepeatableEntry::make('items')
                    ->hiddenLabel()
                    ->placeholder('Belum Barang')
                    ->schema([
                        TextEntry::make('material.name')->label('Material'),
                        TextEntry::make('quantity')->label('Kuantitas')->numeric(),
                        TextEntry::make('unit_price')->label('Harga Satuan')->money('IDR'),
                        TextEntry::make('line_total')->label('Subtotal Pembelian')->money('IDR'),
                    ])->columns(5),
            ])->columnSpanFull(),

            Section::make('Pembayaran')->schema([
                RepeatableEntry::make('payments')
                    ->hiddenLabel()
                    ->placeholder('Belum ada pembayaran')
                    ->schema([
                        TextEntry::make('payment_date')->label('Tanggal Pembayar')->date('d M Y'),
                        TextEntry::make('paymentAccount.name')->label('Akun Pembayaran'),
                        TextEntry::make('payment_method')->label('Metode')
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
                    ])->columns(3),
            ])->columnSpanFull(),
        ]);
    }
}