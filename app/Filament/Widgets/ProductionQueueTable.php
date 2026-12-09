<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Sales\Actions\FulfillSaleAction;
use App\Filament\Resources\Sales\SaleResource;
use App\Models\Sale;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ProductionQueueTable extends TableWidget
{
    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Antrian Produksi & Pengiriman')
            ->query(fn (): Builder => Sale::query()
                ->with('customer')
                ->withSum('items', 'quantity')
                ->whereIn('status', ['draft', 'confirmed'])
                ->orderBy('delivery_date'))
            ->columns([
                TextColumn::make('sku')->label('No. Penjualan')->searchable(),

                TextColumn::make('customer.name')->label('Pelanggan'),

                TextColumn::make('order_date')->label('Tgl Order')->date('d M Y'),

                TextColumn::make('delivery_date')->label('Deadline / Tempo')->date('d M Y'),

                TextColumn::make('items_sum_quantity')
                    ->label('Total Qty')
                    ->numeric()
                    ->suffix(' pcs')
                    ->alignEnd(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'draft'     => 'Menunggu Konfirmasi',
                        'confirmed' => 'Proses Produksi / Siap Kirim',
                        default     => $state,
                    })
                    ->color(fn (string $state) => $state === 'draft' ? 'gray' : 'info'),
            ])
            ->recordActions([
                FulfillSaleAction::make(),

                Action::make('open')
                    ->label('Buka')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (Sale $record) => SaleResource::getUrl('view', ['record' => $record])),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Tidak ada pesanan dalam antrian');
    }
}