<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\PaymentAccount;
use App\Models\ProductVariant;
use App\Models\Sale;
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

class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Penjualan')
                    ->description('Pelanggan, Tanggal dan Status Pembayaran')
                    ->schema([
                        Hidden::make('created_by')
                            ->default(fn () => auth()->id()),
                        TextInput::make('sku')
                            ->label('No. Penjualan')
                            ->required()
                            ->placeholder('SALE-001')
                            ->default(fn () => 'SO-'.now()->format('Ymd').'-'.str_pad(
                                Sale::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT
                            ))
                            ->unique(ignoreRecord: true),
                        Select::make('customer_id')
                            ->relationship('customer', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),
                        Select::make('employee_id')
                            ->relationship('employee', 'name')
                            ->preload()
                            ->label('Karyawan')
                            ->searchable()
                            ->required(),
                        DatePicker::make('order_date')
                            ->label('Tanggal Order')
                            ->default(now())
                            ->required(),
                        DatePicker::make('delivery_date')
                            ->label('Tanggal Tempo')
                            ->afterOrEqual('order_date')
                            ->required(),
                        Toggle::make('ship_now')
                            ->label('Barang langsung dikirim / diserahkan (stok produk langsung berkurang)')
                            ->helperText('Matikan untuk pesanan yang masih harus diproduksi.')
                            ->default(true)
                            ->live()
                            ->dehydrated(false)
                            ->visibleOn('create')
                            ->columnSpanFull(),
                        Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'confirmed' => 'Dikonfirmasi',
                                'shipped' => 'Dikirim',
                                'completed' => 'Selesai',
                                'canceled' => 'Dibatalkan',
                            ])
                            ->disableOptionWhen(function (string $value, ?Sale $record): bool {
                                $stockOut = in_array($record?->status, ['shipped', 'completed'], true);

                                return match ($value) {
                                    'shipped' => true,
                                    'completed' => ! $stockOut,
                                    default => $stockOut
                                };
                            })
                            ->disabled(fn (?Sale $record) => in_array($record?->status, ['completed', 'canceled'], true))
                            ->hidden(fn (Get $get, string $operation) => $operation === 'create' && $get('ship_now'))
                            ->default('draft')
                            ->required(),
                        TextInput::make('discount')
                            ->label('Diskon')
                            ->required()
                            ->prefix('Rp. ')
                            ->default(0)
                            ->numeric()
                            ->minValue(0)
                            ->placeholder('Rp. 4000000')
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),
                        TextInput::make('shipping_fee')
                            ->label('Biaya Pengiriman')
                            ->required()
                            ->placeholder('Rp. 4000000')
                            ->prefix('Rp. ')
                            ->default(0)
                            ->numeric()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),
                        TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->prefix('Rp. ')
                            ->default(0)
                            ->numeric()
                            ->minValue(0)
                            ->readOnly()
                            ->dehydrated(),
                        TextInput::make('total')
                            ->label('Total')
                            ->numeric()
                            ->default(0)
                            ->prefix('Rp. ')
                            ->readOnly()
                            ->dehydrated(),
                        TextInput::make('amount_paid')
                            ->label('Jumlah Bayar')
                            ->prefix('Rp. ')
                            ->default(0)
                            ->numeric()
                            ->readOnly()
                            ->dehydrated(),
                        Select::make('payment_status')
                            ->label('Status Pembayaran')
                            ->options([
                                'unpaid' => 'Belum Lunas',
                                'partial' => 'Sebagian',
                                'paid' => 'Lunas',
                                'giro' => 'Giro',
                            ])
                            ->default('unpaid')
                            ->disabled()
                            ->dehydrated(),
                        TextInput::make('note')
                            ->placeholder('Note Tentang Transaksi'),
                    ])->columns(3)->columnSpanFull(),

                Tabs::make('Detail Penjualan')
                    ->schema([
                        Tab::make('Daftar Barang')
                            ->schema([
                                Repeater::make('items')
                                    ->label('Barang')
                                    ->relationship('items')
                                    ->disabled(fn (?Sale $record) => in_array($record?->status, ['shipped', 'completed'], true))
                                    ->schema([
                                        Select::make('product_variant_id')
                                            ->label('Varian Barang')
                                            ->options(fn () => ProductVariant::query()
                                                ->with('product')
                                                ->get()
                                                ->mapWithKeys(fn (ProductVariant $v) => [
                                                    $v->id => "{$v->product->name} .".strtoupper($v->size)."/ {$v->color} ({$v->sku})".($v->is_active ? '' : '[nonacktif]'),
                                                ]))
                                            ->searchable()
                                            ->distinct()
                                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                            ->live()
                                            ->helperText(function (Get $get): ?string {
                                                $variant = ProductVariant::find($get('product_variant_id'));

                                                return $variant ? "Stok saat ini: {$variant->current_stock} pcs" : null;
                                            })
                                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                                $set('unit_price', (float) (ProductVariant::find($state)?->effective_price ?? 0));
                                                self::lineChanged($get, $set);
                                            })
                                            ->required()
                                            ->columnSpan(2),

                                        TextInput::make('quantity')
                                            ->label('Qty')
                                            ->integer()
                                            ->minValue(1)
                                            ->default(1)
                                            ->live(debounce: 500)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::lineChanged($get, $set))
                                            ->required(),

                                        TextInput::make('unit_price')
                                            ->label('Harga Satuan')
                                            ->numeric()
                                            ->prefix('Rp.   ')
                                            ->minValue(0)
                                            ->live(debounce: 500)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::lineChanged($get, $set))
                                            ->required(),

                                        TextInput::make('discount')
                                            ->label('Diskon')
                                            ->prefix('Rp.   ')
                                            ->numeric()
                                            ->minValue(0)
                                            ->default(0)
                                            ->live(debounce: 500)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::lineChanged($get, $set))
                                            ->required(),

                                        TextInput::make('line_total')
                                            ->label('Subtotal')
                                            ->numeric()
                                            ->prefix('Rp.   ')
                                            ->minValue(0)
                                            ->readOnly()
                                            ->dehydrated(),

                                    ])->columns(6)->defaultItems(1)->minItems(1)->addActionLabel('Tambah Barang')
                                    ->deleteAction(fn (Action $action) => $action->after(fn (Get $get, Set $set) => self::updateTotals($get, $set)))
                                    ->mutateRelationshipDataBeforeCreateUsing(fn (array $data) => self::withLineTotal($data))
                                    ->mutateRelationshipDataBeforeSaveUsing(fn (array $data) => self::withLineTotal($data)),
                            ]),

                        Tab::make('Pembayaran (payment)')
                            ->schema([
                                Repeater::make('payments')
                                    ->label('Pembayaran')
                                    ->relationship('payments')
                                    ->schema([
                                        Hidden::make('created_by')
                                            ->default(fn () => auth()->id()),
                                        // Hidden::make('sale_id')
                                        // ->default(fn(Get $get)=> $get('../../id')),
                                        DatePicker::make('payment_date')
                                            ->label('Tanggal')
                                            ->default(now())
                                            ->required(),
                                        Select::make('payment_type')
                                            ->label('Jenis')
                                            ->options([
                                                'dp' => 'DP',
                                                'payment' => 'Pembayaran / Pelunasan',
                                                'refund' => 'Refund',
                                            ])
                                            ->default('payment')
                                            ->live()
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set, '../../'))
                                            ->required(),

                                        Select::make('payment_account_id')
                                            ->label('Akun Pembayaran')
                                            ->relationship('paymentAccount', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->live()
                                            ->helperText(function (Get $get): ?string {
                                                $paymentAccount = PaymentAccount::find($get('payment_account_id'));

                                                return $paymentAccount
                                                    ? 'Saldo: Rp. '.number_format((float) $paymentAccount->current_balance, 0, ',', '.') : null;
                                            }),

                                        Select::make('payment_method')
                                            ->label('Metode')
                                            ->options([
                                                'cash' => 'Tunai',
                                                'bank_transfer' => 'Transfer Bank',
                                                'credit_card' => 'Kartu Kredit',
                                                'ewallet' => 'E-Wallet',
                                                'giro' => 'Giro',
                                            ])
                                            ->required(),

                                        TextInput::make('amount')
                                            ->label('Jumlah')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->minValue(0.01)
                                            ->live(debounce: 500)
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set, '../../'))
                                            ->required(),
                                        TextInput::make('reference'),
                                        TextInput::make('note')->label('Catatan'),

                                    ])->columns(3)->defaultItems(0)->addActionLabel('Catat Pembayaran')->deleteAction(fn (Action $action) => $action->after(fn (Get $get, Set $set) => self::updateTotals($get, $set))),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    private static function lineChanged(Get $get, Set $set): void
    {
        $line = (float) $get('quantity') * (float) $get('unit_price') - (float) $get('discount');

        $set('line_total', max(0, round($line, 2)));
        self::updateTotals($get, $set, '../../');
    }

    /**
     * Recalculate subtotal, total, amount paid and payment status.
     * $prefix is '' at the form root and '../../' inside a repeater item.
     */
    private static function updateTotals(Get $get, Set $set, string $prefix = ''): void
    {
        $subtotal = round(collect($get("{$prefix}items") ?? [])
            ->sum(fn ($item) => max(0,
                (float) ($item['quantity'] ?? 0) * (float) ($item['unit_price'] ?? 0)
                - (float) ($item['discount'] ?? 0)
            )), 2);

        $total = round(
            $subtotal
            - (float) $get("{$prefix}discount")
            + (float) $get("{$prefix}shipping_fee"),
            2
        );

        // Refunds reduce the amount paid
        $paid = round(max(0, collect($get("{$prefix}payments") ?? [])
            ->sum(fn ($payment) => ($payment['payment_type'] ?? 'payment') === 'refund'
                ? -(float) ($payment['amount'] ?? 0)
                : (float) ($payment['amount'] ?? 0))), 2);

        $set("{$prefix}subtotal", $subtotal);
        $set("{$prefix}total", $total);
        $set("{$prefix}amount_paid", $paid);
        $set("{$prefix}payment_status", match (true) {
            $paid <= 0 => 'unpaid',
            $paid < $total => 'partial',
            default => 'paid',
        });
    }

    /** Never trust the browser for money: recompute the line total on save. */
    private static function withLineTotal(array $data): array
    {
        if (isset($data['quantity'], $data['unit_price'])) {
            $line = $data['quantity'] * $data['unit_price'] - (float) ($data['discount'] ?? 0);

            $data['line_total'] = max(0, round($line, 2));
        }

        return $data;
    }
}
