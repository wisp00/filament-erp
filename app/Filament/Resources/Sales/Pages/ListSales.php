<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Exports\SalesReportExport;
use App\Filament\Resources\Sales\SaleResource;
use App\Filament\Resources\Sales\Widgets\SaleOverview;
use App\Models\Customer;
use App\Models\Sale;
use App\Support\ChartPeriod;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Grid;
// use App\Filament\Widgets\SaleStatsOverview;

class ListSales extends ListRecords
{
    protected static string $resource = SaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->exportActions(),
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            SaleOverview::class,
            // SaleStatsOverview::class,

        ];
    }

    
    protected function exportActions(): Action
    {
        return Action::make('exportReport')
            ->label('Export Laporan')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('gray')
            ->modalHeading('Export Laporan Penjualan')
            ->modalDescription('Excel berisi 3 sheet: Penjualan (per invoice), Detail Item, dan Rekap Produk.')
            ->modalSubmitActionLabel('Download')
            ->schema([
                Grid::make(2)->schema([
                    DatePicker::make('from')
                        ->label('Dari tanggal order')
                        ->default(fn () => now(ChartPeriod::TZ)->startOfMonth())
                        ->required(),

                    DatePicker::make('until')
                        ->label('Sampai tanggal order')
                        ->default(fn () => now(ChartPeriod::TZ))
                        ->afterOrEqual('from')
                        ->required(),
                ]),

                Select::make('statuses')
                    ->label('Status pesanan')
                    ->multiple()
                    ->options(fn () => Sale::query()->distinct()->orderBy('status')->pluck('status', 'status')->all())
                    ->default(fn () => collect(Sale::query()->distinct()->pluck('status'))
                        ->reject(fn ($status) => in_array(strtolower((string) $status), SalesReportExport::EXCLUDED_STATUSES, true))
                        ->values()
                        ->all())
                    ->helperText('Draft dan pesanan batal tidak ikut secara default.')
                    ->required(),

                Select::make('customer_id')
                    ->label('Pelanggan (opsional)')
                    ->options(fn () => Customer::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->placeholder('Semua pelanggan'),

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
                        'summary'  => 'Penjualan (per invoice)',
                        'items'    => 'Detail item',
                        'products' => 'Rekap produk',
                    ])
                    ->default('summary')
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
                $export = SalesReportExport::fromForm($data);

                $path = tempnam(sys_get_temp_dir(), 'sales-');
                $export->write($path);

                return response()->streamDownload(function () use ($path) {
                    readfile($path);
                    @unlink($path);
                }, $export->filename(), ['Content-Type' => $export->contentType()]);
            });
    }
}
