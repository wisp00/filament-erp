<?php

namespace App\Filament\Resources\Purchases\Schemas;

use App\Models\Material;
use App\Models\PaymentAccount;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
// use Filament\Support\RawJs;

class PurchaseForm
{
     public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pembelian')
                    ->description('Detail pemasok dan status transaksi')
                    ->schema([
                        Hidden::make('created_by')
                            ->default(fn () => auth()->id()),

                        TextInput::make('purchase_number')
                            ->label('No. Pembelian')
                            ->default(fn () => 'PB-' . now()->format('Ymd') . '-' . str_pad(
                                Purchase::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT
                            ))
                            ->unique(ignoreRecord: true)
                            ->required(),

                        Select::make('vendor_id')
                            ->label('Vendor')
                            ->relationship('vendor', 'name')
                            ->preload()
                            ->required(),

                        TextInput::make('vendor_invoice_number')
                            ->label('No. Invoice Vendor'),

                        DatePicker::make('purchase_date')
                            ->label('Tanggal Pembelian')
                            ->default(now())
                            ->required(),
                            
                        DatePicker::make('due_date')
                            ->label('Jatuh Tempo')
                            ->afterOrEqual('purchase_date')
                            ->required(),

                        Select::make('status')
                            ->options([
                                'Draft'    => 'Draft',
                                'Dipesan'  => 'Dipesan',
                                'Dikirim' => 'Dikirim',
                                'Diterima' => 'Diterima',
                                'Dibatalkan' => 'Dibatalkan',
                            ])
                            ->disableOptionWhen(fn (string $value) => $value === 'Diterima')
                            ->disabled(fn (?Purchase $record) => $record?->status === 'Diterima')
                            ->hidden(fn (Get $get, string $operation) => $operation === 'create' && $get('receive_now'))
                            ->default('draft')
                            ->required(),

                        TextInput::make('discount')
                            ->label('Diskon')
                            ->numeric()->prefix('Rp')->default(0)->minValue(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),

                        TextInput::make('shipping_cost')
                            ->label('Ongkir')
                            ->numeric()->prefix('Rp')->default(0)->minValue(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),

                        TextInput::make('tax')
                            ->label('Pajak')
                            ->numeric()->prefix('Rp')->default(0)->minValue(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),

                        TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->numeric()->prefix('Rp')->default(0)
                            ->readOnly()->dehydrated(),

                        TextInput::make('total')
                            ->label('Total')
                            ->numeric()->prefix('Rp')->default(0)
                            ->readOnly()->dehydrated(),

                        TextInput::make('amount_paid')
                            ->label('Sudah Dibayar')
                            ->numeric()->prefix('Rp')->default(0)
                            ->readOnly()->dehydrated(),

                        Select::make('payment_status')
                            ->label('Status Bayar')
                            ->options([
                                'Belum Bayar'  => 'Belum Dibayar',
                                'Sebagian' => 'Sebagian',
                                'Lunas'    => 'Lunas',
                            ])
                            ->default('Belum Bayar')
                            ->disabled()->dehydrated(),

                        TextInput::make('note')
                            ->label('Catatan')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        
                        Toggle::make('receive_now')
                            ->label('Barang sudah diterima (stok bahan langsung bertambah)')
                            ->default(true)
                            ->live()
                            ->dehydrated(false)
                            ->visibleOn('create')
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Tabs::make('Detail Pembelian')
                    ->tabs([

                        Tab::make('Daftar Barang (Items)')->schema([
                            Repeater::make('items')
                                ->label('Barang')
                                ->relationship('items')
                                // After goods are received, items are locked so stock can't drift
                                ->disabled(fn (?Purchase $record) => $record?->status === 'Diterima')
                                ->schema([
                                    Select::make('material_id')
                                        ->label('Bahan Baku')
                                        ->relationship('material', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->live()
                                        ->helperText(function (Get $get): ?string {
                                            $material = Material::find($get('material_id'));

                                            return $material
                                                ? 'Stok saat ini: ' . (float) $material->stock_on_hand . ' ' . $material->uom
                                                : null;
                                        })
                                        ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                            $set('unit_price', PurchaseItem::latestPriceFor($state));
                                            self::lineChanged($get, $set);
                                        })
                                        ->required()
                                        ->columnSpan(2),

                                    TextInput::make('quantity')
                                        ->label('Qty')
                                        ->numeric()
                                        ->minValue(0.01)
                                        ->default(1)
                                        ->suffix(fn (Get $get) => Material::find($get('material_id'))?->uom)
                                        ->live(debounce: 500)
                                        ->afterStateUpdated(fn (Get $get, Set $set) => self::lineChanged($get, $set))
                                        ->required(),

                                    TextInput::make('unit_price')
                                        ->label('Harga Satuan')
                                        ->numeric()
                                        ->prefix('Rp')
                                        ->minValue(0.01)
                                        ->live(debounce: 500)
                                        ->afterStateUpdated(fn (Get $get, Set $set) => self::lineChanged($get, $set))
                                        ->required(),

                                    TextInput::make('line_total')
                                        ->label('Subtotal')
                                        ->numeric()
                                        ->prefix('Rp')
                                        ->default(0)
                                        ->readOnly()
                                        ->dehydrated(),
                                ])
                                ->columns(5)
                                ->defaultItems(1)
                                ->addActionLabel('Tambah Barang')
                                ->deleteAction(fn (Action $action) => $action->after(
                                    fn (Get $get, Set $set) => self::updateTotals($get, $set)
                                ))
                                ->mutateRelationshipDataBeforeCreateUsing(fn (array $data) => self::withLineTotal($data))
                                ->mutateRelationshipDataBeforeSaveUsing(fn (array $data) => self::withLineTotal($data)),
                        ]),

                        Tab::make('Pembayaran (Payments)')->schema([
                            Repeater::make('payments')
                                ->label('Pembayaran')
                                ->relationship('payments')
                                ->schema([
                                    Hidden::make('created_by')
                                        ->default(fn () => auth()->id()),

                                    DatePicker::make('payment_date')
                                        ->label('Tanggal Bayar')
                                        ->default(now())
                                        ->required(),

                                    Select::make('payment_account_id')
                                        ->label('Akun Pembayaran')
                                        ->relationship('paymentAccount', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->live()
                                        ->helperText(function(Get $get): ?string{
                                            $paymentAccount = PaymentAccount::find($get('payment_account_id'));
                                            return $paymentAccount 
                                                ? 'Saldo: Rp. ' . number_format((float) $paymentAccount->current_balance, 0, ',', '.'): null; 
                                        }),

                                    Select::make('payment_method')
                                        ->label('Metode')
                                        ->options([
                                            'cash'          => 'Tunai',
                                            'bank_transfer' => 'Transfer Bank',
                                            'credit_card'   => 'Kartu Kredit',
                                            'ewallet'       => 'E-Wallet',
                                            'giro'          => 'Giro',
                                        ])
                                        ->required(),

                                    TextInput::make('amount')
                                        ->label('Jumlah Bayar')
                                        ->prefix('Rp')
                                        ->minValue(0.01)
                                        // ->mask(RawJs::make('$money($input, \',\', \'.\', 0)'))
                                        // ->stripCharacters('.')
                                        // ->formatStateUsing(fn ($state) => filled($state) ? number_format((float) $state, 0, ',', '.') : null)
                                        ->live(debounce: 500)
                                        ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set, '../../'))
                                        ->required(),

                                    TextInput::make('reference')
                                        ->label('No. Referensi'),

                                    TextInput::make('note')
                                        ->label('Catatan'),
                                ])
                                ->columns(3)
                                ->defaultItems(0)
                                ->addActionLabel('Catat Pembayaran')
                                ->deleteAction(fn (Action $action) => $action->after(
                                    fn (Get $get, Set $set) => self::updateTotals($get, $set)
                                )),
                        ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function latestPriceFor(int|string|null $materialId): float
    {
        if (! $materialId) {
            return 0;
        }

        return (float) static::query()
            ->where('material_id', $materialId)
            ->whereHas('purchase', fn ($query) => $query->where('status', 'Diterima'))
            ->latest('id')
            ->value('unit_price');
    }

    /** An item row changed: refresh its own total, then the purchase totals. */
    private static function lineChanged(Get $get, Set $set): void
    {
        $set('line_total', round((float) $get('quantity') * (float) $get('unit_price'), 2));
        self::updateTotals($get, $set, '../../');
    }

    /**
     * Recalculate subtotal, total, amount paid and payment status.
     * $prefix is '' at the form root and '../../' inside a repeater item.
     */
    private static function updateTotals(Get $get, Set $set, string $prefix = ''): void
    {
        $subtotal = round(collect($get("{$prefix}items") ?? [])
            ->sum(fn ($item) => (float) ($item['quantity'] ?? 0) * (float) ($item['unit_price'] ?? 0)), 2);

        $total = round(
            $subtotal
            - (float) $get("{$prefix}discount")
            + (float) $get("{$prefix}shipping_cost")
            + (float) $get("{$prefix}tax"),
            2
        );

        $paid = round(collect($get("{$prefix}payments") ?? [])
            ->sum(fn ($payment) => (float) ($payment['amount'] ?? 0)), 2);

        $set("{$prefix}subtotal", $subtotal);
        $set("{$prefix}total", $total);
        $set("{$prefix}amount_paid", $paid);
        $set("{$prefix}payment_status", match (true) {
            $paid <= 0     => 'Belum Bayar',
            $paid < $total => 'Sebagian',
            default        => 'Lunas',
        });
    }

    /** Never trust the browser for money: recompute the line total on save. */
    private static function withLineTotal(array $data): array
    {
        if (isset($data['quantity'], $data['unit_price'])) {
            $data['line_total'] = round($data['quantity'] * $data['unit_price'], 2);
        }

        return $data;
    }
}