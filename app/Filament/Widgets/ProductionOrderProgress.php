<?php

namespace App\Filament\Widgets;

use App\Support\ChartPeriod;
use App\Support\ProductionStages;
use Carbon\CarbonImmutable;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\On;

class ProductionOrderProgress extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;   // needs the order record of the page it sits on

    public ?Model $record = null;

    protected function getColumns(): int
    {
        return 4;
    }

    #[On('production-order-saved')]
    public function refreshRecord(): void
    {
        $this->record?->refresh();
    }

    protected function getStats(): array
    {
        $order = $this->record;

        if (! $order) {
            return [];
        }

        // ── output ──
        $good = (int) $order->outputs()->sum('quantity');
        $bad = (int) $order->outputs()->sum('defective_quantity');
        $target = (int) $order->planned_quantity;
        $percent = $target > 0 ? (int) round($good / $target * 100) : 0;
        $rejectRate = ($good + $bad) > 0 ? round($bad / ($good + $bad) * 100, 1) : 0;

        // ── cost ──
        $usages = $order->materialUsages()->get();
        $materialActual = (float) $usages->sum(fn ($u) => (float) $u->actual_quantity * (float) $u->unit_cost);
        $materialPlan = (float) $usages->sum(fn ($u) => (float) $u->planned_quantity * (float) $u->unit_cost);
        $labor = (float) $order->tasks()->sum('total_amount');
        $totalCost = $materialActual + $labor;

        // ── schedule ──
        $stage = ProductionStages::stageOf($order->status);
        $due = CarbonImmutable::parse($order->estimated_finish_date)->startOfDay();
        $today = CarbonImmutable::parse(now(ChartPeriod::TZ)->toDateString());

        if ($stage === 'canceled') {
            $schedule = 'Dibatalkan';
            $scheduleColor = 'danger';
        } elseif ($stage === 'completed') {
            $finished = $order->actual_finish_date ? CarbonImmutable::parse($order->actual_finish_date)->startOfDay() : $due;
            $daysLate = (int) $due->diffInDays($finished, false);

            [$schedule, $scheduleColor] = $daysLate > 0
                ? ['Selesai terlambat ' . $daysLate . ' hari', 'warning']
                : ['Selesai tepat waktu', 'success'];
        } else {
            $daysLeft = (int) $today->diffInDays($due, false);

            [$schedule, $scheduleColor] = match (true) {
                $daysLeft < 0   => ['Terlambat ' . abs($daysLeft) . ' hari', 'danger'],
                $daysLeft === 0 => ['Jatuh tempo hari ini', 'warning'],
                $daysLeft <= 3  => ['Sisa ' . $daysLeft . ' hari', 'warning'],
                default         => ['Sisa ' . $daysLeft . ' hari', 'success'],
            };
        }

        return [
            Stat::make('Progres Hasil', number_format($good, 0, ',', '.') . ' / ' . number_format($target, 0, ',', '.') . ' pcs')
                ->description($percent . '% tercapai · cacat ' . number_format($bad, 0, ',', '.') . ' pcs (' . $rejectRate . '%)')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($percent >= 100 ? 'success' : ($good > 0 ? 'primary' : 'gray')),

            Stat::make('Jadwal', $schedule)
                ->description('Estimasi ' . $due->format('d M Y'))
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color($scheduleColor),

            Stat::make('Biaya Berjalan', ChartPeriod::rupiah($totalCost))
                ->description('Bahan ' . ChartPeriod::rupiah($materialActual) . ' (rencana ' . ChartPeriod::rupiah($materialPlan) . ') · Upah ' . ChartPeriod::rupiah($labor))
                ->descriptionIcon('heroicon-m-banknotes'),

            Stat::make('Biaya / Pcs', $good > 0 ? ChartPeriod::rupiah($totalCost / $good) : '-')
                ->description($good > 0 ? 'Dari ' . number_format($good, 0, ',', '.') . ' pcs bagus' : 'Belum ada hasil produksi')
                ->descriptionIcon('heroicon-m-calculator'),
        ];
    }
}