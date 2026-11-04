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
                    ])->columns(3),

                Section::make('Variant')
                    ->schema([
                        Repeater::make('Variant')
                        ->relationship('variants')
                        ->schema([
                            Select::make('products_id')
                            ->relationship('products','name'),
                            TextInput::make('sku')
                            ->required(),
                            Select::make('size')
                            ->options([
                                'xxs'=>'XXS',
                                'xs'=>'XS',
                                's'=>'S',
                                'm'=>'M',
                                'l'=>'L',
                                'xl'=>'XL',
                                'xxl'=>'XXL',
                                'xxxl'=>'XXXL',
                            ])
                            ->default('m'),
                            TextInput::make('color'),
                            TextInput::make('price')
                            ->prefix('Rp. ')
                            ->numeric(),
                            TextInput::make('current_stock')
                            ->numeric(),
                            TextInput::make('avg_cost')
                            ->prefix('Rp. ')
                            ->numeric(),
                            Toggle::make('is_active')
                            ->offColor('danger')
                            ->onColor('success')
                            ->default(true),
                        ])
                        ->columns(3)
                            ->defaultItems(1)
                            ->addActionLabel('Add New Variant'),
                    ]),
            ]);
    }
}
