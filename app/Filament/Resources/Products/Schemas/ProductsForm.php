<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Form')
                    ->schema([
                        Select::make('product_category_id')
                            ->label('Id Category')
                            ->relationship('category', 'name')
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(50),
                        TextInput::make('description')
                            ->maxLength(255),
                        TextInput::make('base_price')
                            ->required()
                            ->prefix('Rp. '),
                        Toggle::make('status')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger'),
                    ])->columns(3)->columnSpanFull(),

                Section::make('Variant')
                    ->schema([
                        Repeater::make('variants')
                            ->label('Variant')
                            ->relationship('variants')
                            ->schema([
                                TextInput::make('sku')
                                    ->required(),
                                TextInput::make('size')
                                    ->datalist([
                                        'xxs' => 'XXS', 'xs' => 'XS', 's' => 'S', 'm' => 'M', 'M/L/XL-SERI' => 'M/L/XL-SERI',
                                        'l' => 'L', 'xl' => 'XL', 'xxl' => 'XXL', 'xxxl' => 'XXXL', 'monya' => 'monya',
                                    ])
                                    // ->default('m')
                                    // ->createOptionForm([
                                    //     TextInput::make('custom_uom')
                                    //         ->label('Satuan Baru')
                                    //         ->required(),
                                    // ])
                                    // ->createOptionUsing(function (array $data): string {
                                    //     return $data['custom_uom'];
                                    // })
                                    ->helperText('Satu satuan untuk pembelian, BOM, dan stok.')
                                    ->required(),
                                TextInput::make('color'),
                                TextInput::make('price')
                                    ->prefix('Rp. ')
                                    ->numeric(),
                                TextInput::make('current_stock')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),
                                TextInput::make('avg_cost')
                                    ->prefix('Rp. ')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),
                                Toggle::make('is_active')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->default(true),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->columnSpanFull()
                            ->addActionLabel('Add Variants'),
                    ])->columnSpanFull(),
            ]);
    }
}
