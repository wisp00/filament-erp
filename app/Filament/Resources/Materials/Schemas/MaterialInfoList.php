<?php

namespace App\Filament\Resources\Materials\Schemas;

use App\Models\Material;
use App\Models\PurchaseItem;
use App\Models\MaterialStockMovement;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class MaterialInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Material')
                ->schema([
                    TextEntry::make('code')->label('Kode')->weight(FontWeight::Bold)->copyable(),
                    TextEntry::make('name')->label('Nama'),
                    TextEntry::make('category')->label('Kategori'),
                    TextEntry::make('material_type')->label('Jenis'),
                    TextEntry::make('variety')->label('Varian'),
                    TextEntry::make('color')->label('Warna'),
                    TextEntry::make('gsm')->label('Gramasi')->suffix(' gsm'),
                    TextEntry::make('uom')->label('Satuan'),
                    IconEntry::make('is_active')->label('Aktif')->boolean(),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Section::make('Stok')
                ->schema([
                    TextEntry::make('stock_on_hand')
                        ->label('Stok Saat Ini')
                        ->numeric()
                        ->suffix(fn (Material $record) => ' ' . $record->uom)
                        ->weight(FontWeight::Bold),

                    TextEntry::make('min_stock')
                        ->label('Stok Minimum')
                        ->numeric()
                        ->suffix(fn (Material $record) => ' ' . $record->uom),

                    TextEntry::make('stock_status')
                        ->label('Status Stok')
                        ->badge()
                        ->state(fn (Material $record) => match (true) {
                            (float) $record->stock_on_hand <= 0                              => 'Habis',
                            (float) $record->stock_on_hand <= (float) $record->min_stock     => 'Menipis',
                            default                                                          => 'Aman',
                        })
                        ->color(fn (string $state) => match ($state) {
                            'Habis'   => 'danger',
                            'Menipis' => 'warning',
                            default   => 'success',
                        }),

                    TextEntry::make('last_price')
                        ->label('Harga Beli Terakhir')
                        ->state(fn (Material $record) => PurchaseItem::latestPriceFor($record->id))
                        ->money('IDR'),
                ])
                ->columns(4)
                ->columnSpanFull(),

            Section::make('Riwayat Stok (20 terakhir)')
                ->schema([
                    RepeatableEntry::make('recentMovements')
                        ->hiddenLabel()
                        ->placeholder('Belum ada pergerakan stok')
                        ->schema([
                            TextEntry::make('moved_at')->label('Tanggal')->date('d M Y'),

                            TextEntry::make('movement_type')
                                ->label('Jenis')
                                ->badge()
                                ->formatStateUsing(fn (?string $state) => match ($state) {
                                    'in'    => 'Masuk',
                                    'out'   => 'Keluar',
                                    default => $state,
                                })
                                ->color(fn (?string $state) => $state === 'in' ? 'success' : 'danger'),

                            TextEntry::make('quantity')->label('Qty')->numeric(),

                            TextEntry::make('reference_type')
                                ->label('Sumber')
                                ->formatStateUsing(fn (?string $state) => match ($state) {
                                    'purchase'   => 'Pembelian',
                                    'production' => 'Produksi',
                                    'adjustment' => 'Penyesuaian',
                                    default      => $state,
                                }),

                            TextEntry::make('note')->label('Catatan')->placeholder('-'),
                        ])
                        ->columns(5),
                ])
                ->columnSpanFull(),
        ]);
    }
}