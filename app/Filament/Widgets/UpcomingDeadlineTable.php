<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Sales\SaleResource;
use App\Models\Sale;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class UpcomingDeadlineTable extends TableWidget
{
    private const TZ = 'Asia/Jakarta';

    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Deadline & Tagihan Terdekat')
            ->query(fn (): Builder => Sale::query()
                ->with('customer')
                ->where('status', '!=', 'canceled')
                ->where(fn (Builder $q) => $q
                    ->whereNotIn('status', ['completed', 'canceled'])
                    ->orWhere('payment_status', '!=', 'paid'))
                ->orderBy('delivery_date'))
            ->columns([
                TextColumn::make('sku')->label('No. Penjualan')->searchable(),

                TextColumn::make('customer.name')->label('Pelanggan'),

                TextColumn::make('delivery_date')
                    ->label('Tanggal Tempo')
                    ->date('d M Y')
                    ->badge()
                    ->color(function (Sale $record): string {
                        $due = Carbon::parse($record->delivery_date)->toDateString();
                        $today = now(self::TZ);

                        return match (true) {
                            $due < $today->toDateString()                     => 'danger',
                            $due <= $today->copy()->addDays(3)->toDateString() => 'warning',
                            default                                           => 'gray',
                        };
                    }),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'draft'     => 'Draft',
                        'confirmed' => 'Dikonfirmasi',
                        'shipped'   => 'Dikirim',
                        'completed' => 'Selesai',
                        'canceled'  => 'Dibatalkan',
                        default     => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'draft'     => 'gray',
                        'confirmed' => 'info',
                        'shipped'   => 'warning',
                        'completed' => 'success',
                        default     => 'danger',
                    }),

                TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'unpaid'  => 'Belum Lunas',
                        'partial' => 'Sebagian',
                        'paid'    => 'Lunas',
                        'giro'    => 'Giro',
                        default   => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'unpaid'  => 'danger',
                        'partial' => 'warning',
                        'paid'    => 'success',
                        default   => 'info',
                    }),

                TextColumn::make('outstanding')
                    ->label('Sisa Tagihan')
                    ->state(fn (Sale $record) => max(0, (float) $record->total - (float) $record->amount_paid))
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->alignEnd(),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Buka')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (Sale $record) => SaleResource::getUrl('view', ['record' => $record])),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Tidak ada deadline atau tagihan terbuka');
    }
}