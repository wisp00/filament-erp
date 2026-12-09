<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Exports\PurchaseExport;
use App\Filament\Resources\Purchases\PurchaseResource;
use App\Filament\Resources\Purchases\Widgets\PurchaseOverview;
use App\Models\Purchase;
use App\Models\Vendor;
use App\Support\ChartPeriod;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;

class ListPurchases extends ListRecords
{
    protected static string $resource = PurchaseResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            PurchaseOverview::class,
        ];
    }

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
            ->label('Export Laporan')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('gray')
            ->modalHeading('Export Laporan Pembelian')
            ->modalDescription('Excel berisi 4 sheet: Pembelian, Detail Item, Rekap Bahan, dan Rekap Vendor.')
            ->modalSubmitActionLabel('Download')
            ->schema([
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

                Select::make('statuses')
                    ->label('Status pembelian')
                    ->multiple()
                    // the statuses that really exist in your data, so this never drifts from the form
                    ->options(fn () => Purchase::query()->distinct()->orderBy('status')->pluck('status', 'status')->all())
                    ->default(fn () => Purchase::query()->distinct()->pluck('status')
                        ->reject(fn ($status) => in_array(strtolower((string) $status), PurchaseExport::NON_BINDING_STATUSES, true))
                        ->values()
                        ->all())
                    ->helperText('Draft dan dibatalkan tidak ikut secara default.')
                    ->required(),

                Select::make('vendor_id')
                    ->label('Vendor (opsional)')
                    ->options(fn () => Vendor::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->placeholder('Semua vendor'),

                Toggle::make('only_unpaid')
                    ->label('Hanya yang masih ada sisa hutang')
                    ->default(false),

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
                        'purchases' => 'Pembelian',
                        'items'     => 'Detail item',
                        'materials' => 'Rekap bahan',
                        'vendors'   => 'Rekap vendor',
                    ])
                    ->default('purchases')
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
                $export = PurchaseExport::fromForm($data);

                $path = tempnam(sys_get_temp_dir(), 'purchase-');
                $export->write($path);

                return response()->streamDownload(function () use ($path) {
                    readfile($path);
                    @unlink($path);
                }, $export->filename(), ['Content-Type' => $export->contentType()]);
            });
    }
}
