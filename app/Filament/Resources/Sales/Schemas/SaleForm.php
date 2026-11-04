<?php

namespace App\Filament\Resources\Sales\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;


class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        $calculateTotal = function (Get $get, Set $set) {
            $subtotal = (float) ($get('subtotal') ?? 0);
            $discount = (float) ($get('discount') ?? 0);
            $shippingFee = (float) ($get('shipping_fee') ?? 0);
            
            $set('total', $subtotal - $discount + $shippingFee);
        };

        return $schema
            ->components([
                Hidden::make('created_by')
                    ->default(fn () => auth()->id()),
                TextInput::make('sku')
                ->required()
                ->placeholder('SALE-001'),
                Select::make('customer_id')
                ->relationship('customer','name')
                ->preload(),
                Select::make('employee_id')
                ->relationship('employee','name')
                ->preload(),
                DatePicker::make('order_date'),
                DatePicker::make('delivery_date'),
                Toggle::make('status')
                ->default(true)
                ->onColor('success')
                ->offColor('danger'),
                Select::make('paymemt_status')
                ->options([
                    'paid' => 'Lunas',
                    'unpaid' => 'Belum Lunas',
                    'partial' => 'DP',
                    'hutang' => 'Hutang',
                ])
                ->default('pending')
                ->required(),
                TextInput::make('subtotal')
                ->required()
                ->live(onBlur: true)
                ->placeholder('Rp. 4000000')
                ->prefix('Rp. ')
                ->afterStateUpdated($calculateTotal),
                TextInput::make('discount')
                ->required()
                ->live(onBlur: true)
                ->prefix('Rp. ')
                ->default(0)
                ->numeric()
                ->placeholder('Rp. 4000000')
                ->afterStateUpdated($calculateTotal),
                TextInput::make('shipping_fee')
                ->required()
                ->placeholder('Rp. 4000000')
                ->prefix('Rp. ')
                ->default(0)
                ->numeric()
                ->live(onBlur: true)
                ->afterStateUpdated($calculateTotal),
                TextInput::make('total')
                ->required()
                ->numeric()
                ->prefix('Rp. ')
                ->readOnly(),
                TextInput::make('amount_paid')
                ->required()
                ->prefix('Rp. ')
                ->default(0)
                ->numeric()
                ->placeholder('Rp. 4000000'),
                TextInput::make('note')
                ->placeholder('Note Tentang Transaksi')                
            ]);
    }
}
