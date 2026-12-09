<?php

namespace App\Filament\Resources\ProductionOrders\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class ProductionOrderInfoList
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Production Order')
                ->schema([
                    TextEntry::make('order_number')->weight(FontWeight::Bold)->copyable()->label('No. Produksi'),
                    TextEntry::make('product.name')->label('Produk'),
                    TextEntry::make('sale.sku')->label('Pesanan (Opsional'),
                    TextEntry::make('planned_quantity')->label('Target Produksi'),
                    TextEntry::make('output_sum_quantity')->label('Hasil Jadi'),
                    TextEntry::make('status')->label('Status')->badge()
                        ->formatStateUsing(fn (string $state) => match ($state) {
                            'Draft' => 'Draft',
                            'Potong' => 'Potong',
                            'Jahit' => 'Jahit',
                            'Finishing' => 'Finishing',
                            'Selesai' => 'Selesai',
                            'canceled' => 'Canceled',
                            default => $state,
                        })
                        ->color(fn (string $state) => match ($state) {
                            'Draft' => 'gray',
                            'Potong' => 'primary',
                            'Jahit' => 'info',
                            'Finishing' => 'warning',
                            'Selesai' => 'success',
                            'Canceled' => 'danger',
                            default => 'gray',
                        }),
                    TextEntry::make('start_date')->label('Tanggal Mulai')->date('d M Y'),
                    TextEntry::make('estimate_finish_date')->label('Perkiraan Siap')->date('d M Y'),
                    TextEntry::make('actual_finish_date')->label('Tanggal Siap')->date('d M Y'),
                    TextEntry::make('note')->label('Catatan')->placeholder('-')->columnSpanFull(),
                ])->columns(3)->columnSpanFull(),

            Tabs::make('Detail Produksi')
                ->tabs([
                    Tab::make('Bahan Baku')->schema([
                        RepeatableEntry::make('materialUsages')
                            ->hiddenLabel()
                            ->placeholder('Belum Ada Bahan')
                            ->schema([
                                TextEntry::make('material_id')->label('Material'),
                                // ->state(fn ($record) => self::materialLabel($record->material_id))->columnSpan(2),
                                TextEntry::make('planned_quantity')->label('Rencana Penggunaan Bahan'),
                                TextEntry::make('actual_quantity')->label('Total Penggunaan Bahan'),
                                TextEntry::make('unit_cost')->label('Harga Satuan'),
                            ])->columns(4),
                    ]),
                    Tab::make('Tugas & Upah')->schema([
                        RepeatableEntry::make('tasks')
                            ->hiddenLabel()
                            ->placeholder('Belum Ada Entry')
                            ->schema([
                                TextEntry::make('employee_id')->label('Karyawan'),
                                // ->state(fn ($record) => self::employeeLabel($record->employee_id))->columnSpan(2),
                                TextEntry::make('task_type')->label('Tahap'),
                                TextEntry::make('task_date')->label('Tanggal')->date('d M Y'),
                                TextEntry::make('quantity')->label('Kuantitas'),
                                TextEntry::make('rate')->label('Upah / Pcs')->money('IDR'),
                                TextEntry::make('total_amount')->label('Total Upah')->money('IDR'),
                            ])->columns(3),
                    ]),
                    Tab::make('Hasil Produksi')->schema([
                        RepeatableEntry::make('outputs')
                            ->hiddenLabel()
                            ->placeholder('Belum Ada Entry')
                            ->schema([
                                TextEntry::make('product_variant_id')->label('Hasil'),
                                // ->state(fn ($record) => self::variantLabel($record->product_variant_id))->columnSpan(2),
                                TextEntry::make('quantity')->label('Total Jadi'),
                                TextEntry::make('defective_quantity')->label('Total Reject'),
                                TextEntry::make('produced_date')->label('Tanggal'),
                            ])->columns(4),
                    ]),
                ])->columnSpanFull(),
        ]);
    }

    // private static function variantLabel(?int $variantId): string
    // {
    //     $variant = ProductVariant::with('product')->find($variantId);

    //     return $variant
    //         ? "{$variant->product->name} · " . strtoupper($variant->size) . " / {$variant->color} ({$variant->sku})"
    //         : '-';
    // }
}
