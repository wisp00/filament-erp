<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Produk')
                ->schema([
                    TextEntry::make('category.name')
                        ->label('Kategori'),

                    TextEntry::make('name')
                        ->label('Nama Produk'),

                    TextEntry::make('base_price')
                        ->label('Harga Dasar')
                        ->money('IDR', locale: 'id'),

                    TextEntry::make('total_stock')
                        ->label('Total Stok')
                        ->state(fn (Product $record) => (int) $record->variants()->sum('current_stock'))
                        ->badge()
                        ->color(fn ($state): string => match (true) {
                            (int) $state <= 0 => 'danger',
                            (int) $state <= 10 => 'warning',
                            default => 'success',
                        }),

                    IconEntry::make('status')
                        ->label('Status')
                        ->boolean(),

                    TextEntry::make('description')
                        ->label('Deskripsi')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ])
                ->columns(3)->columnSpanFull(),

            Section::make('Varian')
                ->schema([
                    RepeatableEntry::make('variants')
                        ->hiddenLabel()
                        ->schema([
                            TextEntry::make('sku')
                                ->label('SKU'),

                            TextEntry::make('size')
                                ->label('Ukuran')
                                ->badge()
                                ->formatStateUsing(fn ($state) => strtoupper($state)),

                            TextEntry::make('color')
                                ->label('Warna'),

                            TextEntry::make('effective_price')
                                ->label('Harga')
                                ->money('IDR', locale: 'id'),

                            TextEntry::make('current_stock')
                                ->label('Stok')
                                ->badge()
                                ->color(fn ($state): string => match (true) {
                                    (int) $state <= 0 => 'danger',
                                    (int) $state <= 10 => 'warning',
                                    default => 'success',
                                }),

                            TextEntry::make('avg_cost')
                                ->label('HPP Rata-rata')
                                ->money('IDR', locale: 'id'),

                            IconEntry::make('is_active')
                                ->label('Aktif')
                                ->boolean(),
                        ])->columns(3),
                        
                ])->columnSpanFull(),
        ]);
    }
}