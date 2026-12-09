<?php

namespace App\Filament\Resources\Materials\Schemas;

use App\Models\Material;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Material')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->placeholder('e.g Combed 24s')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, string $operation) {
                                if ($operation === 'create' && filled($state)) {
                                    $set('code', Material::generateCode($state));
                                }
                            })
                            ->columnSpanFull(),

                        TextInput::make('code')
                            ->label('Kode')
                            ->helperText('Dibuat otomatis dari nama.')
                            ->readOnly()
                            ->maxLength(60),

                        TextInput::make('category')
                            ->label('Kategori')
                            ->placeholder('e.g Bahan, Kancing, Benang')
                            ->required()
                            ->maxLength(50),

                        TextInput::make('material_type')
                            ->label('Material Type')
                            ->placeholder('e.g 24S'),

                        TextInput::make('variety')
                            ->label('Variety')
                            ->placeholder('e.g Polos')
                            ->maxLength(50),

                        TextInput::make('color')
                            ->label('Warna')
                            ->placeholder('e.g Cokelat Tua')
                            ->maxLength(50),

                        TextInput::make('gsm')
                            ->label('GSM')
                            ->placeholder('e.g 300')
                            ->numeric()
                            ->minValue(0),

                        Select::make('uom')
                            ->label('Satuan')
                            ->options([
                                'Meter' => 'Meter',
                                'Yard' => 'Yard',
                                'KG' => 'Kilogram',
                                'Gram' => 'Gram',
                                'Roll' => 'Roll',
                                'Cone' => 'Cone',
                                'Pcs' => 'Pcs',
                            ])
                            ->searchable()
                            ->helperText('Satu satuan untuk pembelian, BOM, dan stok.')
                            ->required(),

                        TextInput::make('min_stock')
                            ->label('Stok Minimum')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        // Display only: changed by purchases, production and stock adjustments
                        TextInput::make('stock_on_hand')
                            ->label('Stok Saat Ini')
                            ->numeric()
                            ->helperText('Berubah otomatis dari pembelian, produksi, dan penyesuaian stok.')
                            ->disabled()
                            ->dehydrated(false)
                            ->visibleOn(['edit', 'view']),

                        Toggle::make('is_active')
                            ->label('Active Status')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger')
                            ->columnSpanFull()
                            ->disabled()
                            ->dehydrated(false)
                            ->visibleOn(['edit', 'view']),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
