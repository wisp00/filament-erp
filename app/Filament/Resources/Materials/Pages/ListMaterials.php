<?php

namespace App\Filament\Resources\Materials\Pages;

use App\Exports\MaterialExport;
use App\Filament\Resources\Materials\MaterialResource;
use App\Models\Material;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;

class ListMaterials extends ListRecords
{
    protected static string $resource = MaterialResource::class;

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
            ->label('Export Bahan')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('gray')
            ->modalHeading('Export Data Bahan')
            ->modalDescription('Kondisi stok saat ini. Excel berisi 2 sheet: Stok Bahan dan Dipakai di Produk.')
            ->modalSubmitActionLabel('Download')
            ->schema([
                Select::make('category')
                    ->label('Kategori (opsional)')
                    ->options(fn () => Material::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category', 'category')->all())
                    ->placeholder('Semua kategori'),

                Select::make('stock_filter')
                    ->label('Tampilkan')
                    ->options(MaterialExport::STOCK_FILTERS)
                    ->default('all')
                    ->helperText('"Menipis" = stok sudah di bawah atau sama dengan stok minimum.')
                    ->required(),

                Toggle::make('include_inactive')
                    ->label('Sertakan bahan nonaktif')
                    ->default(false),

                Select::make('format')
                    ->label('Format file')
                    ->options([
                        'xlsx' => 'Excel (.xlsx), 2 sheet',
                        'csv'  => 'CSV, 1 tabel',
                    ])
                    ->default('xlsx')
                    ->live()
                    ->required(),

                Select::make('csv_sheet')
                    ->label('Isi CSV')
                    ->options([
                        'stock' => 'Stok bahan',
                        'bom'   => 'Dipakai di produk',
                    ])
                    ->default('stock')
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
                $export = MaterialExport::fromForm($data);

                $path = tempnam(sys_get_temp_dir(), 'material-');
                $export->write($path);

                return response()->streamDownload(function () use ($path) {
                    readfile($path);
                    @unlink($path);
                }, $export->filename(), ['Content-Type' => $export->contentType()]);
            });
    }
}