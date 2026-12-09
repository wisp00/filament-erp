<?php

namespace App\Filament\Resources\ProductionOrders\Pages;

use App\Exports\ProductionOrderExport;
use App\Filament\Resources\ProductionOrders\ProductionOrderResource;
use App\Filament\Widgets\ProductionOrderStats;
use App\Filament\Widgets\ProductionOutputChart;
use App\Filament\Widgets\ProductionStageChart;
use App\Models\Product;
use App\Support\ChartPeriod;
use App\Support\ProductionStages;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;

class ListProductionOrders extends ListRecords
{
    protected static string $resource = ProductionOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->exportAction(),
            CreateAction::make(),
            
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            ProductionOrderStats::class,   // full width
            ProductionStageChart::class,   // half
            ProductionOutputChart::class,  // half
        ];
    }

    protected function exportAction(): Action
    {
        return Action::make('exportReport')
            ->label('Export Laporan')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('gray')
            ->modalHeading('Export Laporan Produksi')
            ->modalDescription('Excel berisi 4 sheet: Order Produksi, Hasil Produksi, Pemakaian Bahan, dan Upah Tugas.')
            ->modalSubmitActionLabel('Download')
            ->schema([
                Select::make('date_field')
                    ->label('Periode berdasarkan')
                    ->options(ProductionOrderExport::DATE_FIELDS)
                    ->default('start_date')
                    ->helperText('"Selesai aktual" hanya memuat order yang sudah punya tanggal selesai.')
                    ->required(),

                Grid::make(2)->schema([
                    DatePicker::make('from')
                        ->label('Dari tanggal')
                        ->default(fn () => now(ChartPeriod::TZ)->startOfMonth())
                        ->required(),

                    DatePicker::make('until')
                        ->label('Sampai tanggal')
                        ->default(fn () => now(ChartPeriod::TZ))
                        ->afterOrEqual('from')
                        ->required(),
                ]),

                Select::make('stages')
                    ->label('Status produksi')
                    ->multiple()
                    ->options(fn () => collect(ProductionStages::FLOW)
                        ->mapWithKeys(fn (string $stage) => [$stage => ProductionStages::LABELS[$stage]])
                        ->all())
                    ->default(fn () => array_values(array_diff(ProductionStages::FLOW, ['canceled'])))
                    ->helperText('Order yang dibatalkan tidak ikut secara default.')
                    ->required(),

                Select::make('product_id')
                    ->label('Produk (opsional)')
                    ->options(fn () => Product::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->placeholder('Semua produk'),

                Select::make('format')
                    ->label('Format file')
                    ->options([
                        'xlsx' => 'Excel (.xlsx), 4 sheet',
                        'csv'  => 'CSV, 1 tabel',
                    ])
                    ->default('xlsx')
                    ->live()
                    ->required(),

                Select::make('csv_sheet')
                    ->label('Isi CSV')
                    ->options([
                        'orders'    => 'Order produksi',
                        'outputs'   => 'Hasil produksi',
                        'materials' => 'Pemakaian bahan',
                        'tasks'     => 'Upah tugas',
                    ])
                    ->default('orders')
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
                $export = ProductionOrderExport::fromForm($data);

                $path = tempnam(sys_get_temp_dir(), 'production-');
                $export->write($path);

                return response()->streamDownload(function () use ($path) {
                    readfile($path);
                    @unlink($path);
                }, $export->filename(), ['Content-Type' => $export->contentType()]);
            });
    }
}
