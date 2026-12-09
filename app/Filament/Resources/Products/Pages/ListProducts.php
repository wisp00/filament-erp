<?php

namespace App\Filament\Resources\Products\Pages;

use App\Exports\ProductExport;
use App\Filament\Resources\Products\ProductsResource;
use App\Models\ProductCategory;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->exportAction(),
            CreateAction::make(),
        ];
    }

    protected function exportAction(): Action
    {
        return Action::make('exportReport')
            ->label('Export Produk')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('gray')
            ->modalHeading('Export Data Produk')
            ->modalDescription('Kondisi saat ini. Excel berisi 3 sheet: Produk, Varian & Stok, dan Kebutuhan Bahan (BOM).')
            ->modalSubmitActionLabel('Download')
            ->schema([
                Select::make('category_id')
                    ->label('Kategori (opsional)')
                    ->options(fn () => ProductCategory::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->placeholder('Semua kategori'),

                Toggle::make('include_inactive')
                    ->label('Sertakan produk dan varian nonaktif')
                    ->default(false),

                Select::make('format')
                    ->label('Format file')
                    ->options([
                        'xlsx' => 'Excel (.xlsx), 3 sheet',
                        'csv'  => 'CSV, 1 tabel',
                    ])
                    ->default('xlsx')
                    ->live()
                    ->required(),

                Select::make('csv_sheet')
                    ->label('Isi CSV')
                    ->options([
                        'products' => 'Produk',
                        'variants' => 'Varian & stok',
                        'bom'      => 'Kebutuhan bahan (BOM)',
                    ])
                    ->default('products')
                    ->visible(fn (Get $get) => $get('format') === 'csv'),

                Select::make('delimiter')
                    ->label('Pemisah kolom CSV')
                    ->options([
                        ';' => 'Titik koma ( ; ), untuk Excel Indonesia',
                        ',' => 'Koma ( , )',
                    ])
                    ->default(';')
                    ->visible(fn (Get $get) => $get('format') === 'csv'),
            ])
            ->action(function (array $data) {
                $export = ProductExport::fromForm($data);

                $path = tempnam(sys_get_temp_dir(), 'product-');
                $export->write($path);

                return response()->streamDownload(function () use ($path) {
                    readfile($path);
                    @unlink($path);
                }, $export->filename(), ['Content-Type' => $export->contentType()]);
            });
    }
}