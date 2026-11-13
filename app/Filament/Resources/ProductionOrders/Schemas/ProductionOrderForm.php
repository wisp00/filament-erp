<?php

namespace App\Filament\Resources\ProductionOrders\Schemas;

use App\Models\Material;
use App\Models\ProductionOrder;
use App\Models\ProductMaterial;
use App\Models\ProductVariant;
use App\Models\PurchaseItem;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ProductionOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Production Order')
            ->disabled(fn (?ProductionOrder $record): bool => $record?->status === 'completed')
                ->schema([
                    TextInput::make('order_number')
                        ->label('No. Produksi')
                        ->numeric()
                        ->default(fn () => (ProductionOrder::max('order_number') ?? 0) + 1)
                        ->unique(ignoreRecord: true)
                        ->required(),

                    Select::make('product_id')
                        ->label('Produk')
                        ->relationship('product', 'name')
                        ->searchable()
                        ->preload()
                        ->live()
                        ->required(),

                    Select::make('sale_id')
                        ->label('Pesanan (opsional)')
                        ->relationship('sale', 'sku')
                        ->searchable()
                        ->preload(),

                    TextInput::make('planned_quantity')
                        ->label('Target Qty')
                        ->numeric()
                        ->minValue(1)
                        ->live(onBlur: true)
                        ->required(),

                    DatePicker::make('start_date')
                        ->label('Mulai')
                        ->default(now())
                        ->required(),

                    DatePicker::make('estimated_finish_date')
                        ->label('Estimasi Selesai')
                        ->afterOrEqual('start_date')
                        ->required(),

                    DatePicker::make('actual_finish_date')
                        ->label('Selesai Aktual')
                        ->afterOrEqual('start_date'),

                    Select::make('status')
                        ->options([
                            'planned'   => 'Planned',
                            'cutting'   => 'Cutting',
                            'sewing'    => 'Sewing',
                            'finishing' => 'Finishing',
                            'completed' => 'Completed',
                            'canceled'  => 'Canceled',
                        ])
                        ->disableOptionWhen(fn (string $value) => $value === 'completed')
                        ->helperText('Completed hanya lewat tombol Selesaikan Produksi.')
                        ->default('planned')
                        ->required(),

                    TextInput::make('note')
                        ->label('Catatan')
                        ->maxLength(255),

                    Hidden::make('created_by')
                        ->default(fn () => auth()->id()),
                ])
                ->columnSpanFull()
                ->columns(3),

            Tabs::make('Detail Produksi')
                ->disabled(fn (?ProductionOrder $record): bool => $record?->status === 'completed')
                ->tabs([

                    // ───────── 1. Bahan baku ─────────
                    Tab::make('Bahan Baku')->schema([
                        Actions::make([
                            Action::make('fillFromBom')
                                ->label('Isi dari BOM (ganti baris saat ini)')
                                ->icon('heroicon-o-arrow-path')
                                ->color('gray')
                                ->disabled(fn (Get $get) => blank($get('product_id')) || blank($get('planned_quantity')))
                                ->action(function (Get $get, Set $set): void {
                                    $qty = (float) $get('planned_quantity');

                                    $rows = ProductMaterial::query()
                                        ->where('product_id', $get('product_id'))
                                        ->get()
                                        ->map(fn (ProductMaterial $bom) => [
                                            'material_id'      => $bom->material_id,
                                            'planned_quantity' => round($bom->quantity_per_unit * $qty, 2),
                                            'actual_quantity'  => 0,
                                            'unit_cost' => PurchaseItem::latestPriceFor($bom->material_id),
                                        ])
                                        ->all();

                                    $set('materialUsages', $rows);
                                }),
                        ]),

                        Repeater::make('materialUsages')
                            ->label('Pemakaian Bahan')
                            ->relationship('materialUsages')
                            ->schema([
                                Select::make('material_id')
                                    ->label('Bahan')
                                    ->relationship('material', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->live()
                                    ->helperText(function (Get $get): ?string {
                                        $material = Material::find($get('material_id'));

                                        return $material
                                            ? 'Stok tersedia: ' . (float) $material->stock_on_hand . ' ' . $material->uom
                                            : null;
                                    })
                                    ->afterStateUpdated(fn ($state, Set $set) => $set('unit_cost', PurchaseItem::latestPriceFor($state)))
                                    ->required(),

                                TextInput::make('planned_quantity')
                                    ->label('Rencana')
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffix(fn (Get $get) => Material::find($get('material_id'))?->uom)
                                    ->required(),

                                TextInput::make('actual_quantity')
                                    ->label('Aktual')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->suffix(fn (Get $get) => Material::find($get('material_id'))?->uom)
                                    ->required(),

                                TextInput::make('unit_cost')
                                    ->label('Harga Satuan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->default(0)
                                    ->required(),
                            ])
                            ->columns(4)
                            ->defaultItems(0)
                            ->addActionLabel('Tambah bahan'),
                    ]),

                    // ───────── 2. Tugas & upah ─────────
                    Tab::make('Tugas & Upah')->schema([
                        Repeater::make('tasks')
                            ->label('Tugas Karyawan')
                            ->relationship('tasks')
                            ->schema([
                                Select::make('employee_id')
                                    ->label('Karyawan')
                                    ->relationship('employee', 'name', fn ($query) => $query->where('is_active', true))
                                    ->searchable()
                                    ->preload()
                                    ->disabled(fn (Get $get) => filled($get('payroll_id')))
                                    ->required(),

                                Select::make('task_type')
                                    ->label('Tahap')
                                    ->options([
                                        'cutting'   => 'Cutting',
                                        'sewing'    => 'Sewing',
                                        'finishing' => 'Finishing',
                                    ])
                                    ->disabled(fn (Get $get) => filled($get('payroll_id')))
                                    ->required(),

                                DatePicker::make('task_date')
                                    ->label('Tanggal')
                                    ->default(now())
                                    ->disabled(fn (Get $get) => filled($get('payroll_id')))
                                    ->required(),

                                TextInput::make('quantity')
                                    ->label('Qty')
                                    ->numeric()
                                    ->minValue(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                        'total_amount',
                                        (int) $get('quantity') * (float) $get('rate'),
                                    ))
                                    ->disabled(fn (Get $get) => filled($get('payroll_id')))
                                    ->required(),

                                TextInput::make('rate')
                                    ->label('Upah / pcs')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->minValue(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                        'total_amount',
                                        (int) $get('quantity') * (float) $get('rate'),
                                    ))
                                    ->disabled(fn (Get $get) => filled($get('payroll_id')))
                                    ->required(),

                                TextInput::make('total_amount')
                                    ->label('Total Upah')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->default(0)
                                    ->readOnly()
                                    ->dehydrated(),

                                // keeps the link to payroll; paid rows are locked above
                                Hidden::make('payroll_id'),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->addActionLabel('Tambah tugas')
                            ->mutateRelationshipDataBeforeCreateUsing(fn (array $data) => self::withTotal($data))
                            ->mutateRelationshipDataBeforeSaveUsing(fn (array $data) => self::withTotal($data)),
                    ]),

                    // ───────── 3. Hasil produksi ─────────
                    Tab::make('Hasil Produksi')->schema([
                        Repeater::make('outputs')
                            ->label('Hasil per Varian')
                            ->relationship('outputs')
                            ->schema([
                                Select::make('product_variant_id')
                                    ->label('Varian')
                                    ->options(fn (Get $get) => ProductVariant::query()
                                        ->where('product_id', $get('../../product_id'))
                                        ->get()
                                        ->mapWithKeys(fn (ProductVariant $v) => [
                                            $v->id => "{$v->sku} · {$v->size} / {$v->color}",
                                        ]))
                                    ->searchable()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->required(),

                                TextInput::make('quantity')
                                    ->label('Qty Bagus')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required(),

                                TextInput::make('defective_quantity')
                                    ->label('Qty Cacat')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required(),

                                DatePicker::make('produced_date')
                                    ->label('Tanggal Produksi')
                                    ->default(now())
                                    ->required(),
                            ])
                            ->columns(4)
                            ->defaultItems(0)
                            ->addActionLabel('Tambah varian'),
                    ]),
                ])
                ->columnSpanFull(),
        ]);
    }

    /** Never trust the browser for money: recompute the wage total on save. */
    private static function withTotal(array $data): array
    {
        if (isset($data['quantity'], $data['rate'])) {
            $data['total_amount'] = $data['quantity'] * $data['rate'];
        }

        return $data;
    }
}