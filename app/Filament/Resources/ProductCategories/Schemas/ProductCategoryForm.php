<?php

namespace App\Filament\Resources\ProductCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Daftar Kategori Produk')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->label('Nama Kategori')
                            ->maxLength(255)
                            ->placeholder('e.g Kaos Pria'),
                        TextInput::make('model')
                            ->label('Model')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g Oversize Bordir'),
                        TextInput::make('description')
                            ->label('Deskripsi')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->placeholder('e.g Deskripsi'),
                    ])->columns(2)->columnSpanFull(),

            ]);
    }
}
