<?php

namespace App\Filament\Resources\Purchases\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PurchaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pembelian')
                ->description('Detail pemasok dan status transaksi')
                ->schema([
                    Hidden::make('created_by')
                        ->default(fn () => auth()->id()),
                    TextInput::make('purchase_number')
                    ->required(),
                    Select::make('vendor_id')
                    ->relationship('vendor','name')
                    ->preload()
                    ->required(),
                    TextInput::make('vendor_invoice_number'),
                    DatePicker::make('purchase_date'),
                    DatePicker::make('due_date'),
                    TextInput::make('subtotal')
                    ->required(),
                    TextInput::make('discount'),
                    TextInput::make('status'),
                    TextInput::make('payment_status'),
                    TextInput::make('shipping_cost'),
                    TextInput::make('taax'),
                    TextInput::make('total'),
                    TextInput::make('amount_paid'),
                    TextInput::make('note'),
                ])->columns(3),

                Section::make('Daftar Barang (Items)')
                    ->description('Bahan baku atau barang yang dibeli')
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items') // Uses items() in Purchase model
                            ->schema([
                                Select::make('material_id')
                                    ->label('Bahan Baku')
                                    ->relationship('material', 'name')
                                    ->searchable()
                                    ->required()
                                    ->columnSpan(2),

                                TextInput::make('quantity')
                                    ->label('Qty')
                                    ->numeric()
                                    ->required()
                                    ->default(1)
                                    ->live(debounce: 500)
                                    ->columnSpanFull()
                                    ->afterStateUpdated(function ($get, $set) {
                                        $qty = floatval($get('quantity'));
                                        $price = floatval($get('unit_price'));
                                        $set('subtotal', $qty * $price);
                                    }),

                                TextInput::make('unit_price')
                                    ->label('Harga Satuan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required()
                                    ->columnSpanFull()
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(function ($get, $set) {
                                        $qty = floatval($get('quantity'));
                                        $price = floatval($get('unit_price'));
                                        $set('subtotal', $qty * $price);
                                    }),

                                TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->columnSpanFull()
                                    ->prefix('Rp')
                                    ->readOnly(),
                            ])
                            ->columns(5)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Barang Baru'),
                    ]),
                    Section::make('Pembayaran (Payments)')
                    ->description('Catatan cicilan atau pelunasan')
                    ->collapsed() // Keeps it folded by default
                    ->schema([
                        Repeater::make('payments')
                            ->relationship('payments') // Uses payments() in Purchase model
                            ->schema([
                                DatePicker::make('payment_date')
                                    ->label('Tanggal Bayar')
                                    ->default(now())
                                    ->required(),

                                Select::make('payment_method')
                                    ->label('Metode Bayar')
                                    ->options([
                                        'cash' => 'Tunai (Cash)',
                                        'transfer' => 'Transfer Bank',
                                        'qris' => 'QRIS',
                                    ])
                                    ->required(),

                                TextInput::make('amount')
                                    ->label('Jumlah Bayar')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required(),
                            ])
                            ->columns(3)
                            ->addActionLabel('Catat Pembayaran Baru'),
                    ]),
            ]);
    }
}
