<?php

use App\Models\ChartOfAccount;
use App\Models\Concerns\PostsToLedger;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\OperationalExpense;
use App\Models\PaymentAccount;
use App\Models\Payroll;
use App\Models\PurchasePayment;
use App\Models\SalePayment;
use Illuminate\Support\Facades\Artisan;

Artisan::command('accounting:diagnose', function () {
    $this->info('1) Source models: trait and journals');
    foreach ([PurchasePayment::class, SalePayment::class, OperationalExpense::class, Payroll::class] as $class) {
        $usesTrait = in_array(PostsToLedger::class, class_uses_recursive($class));
        $total     = $class::count();
        $unposted  = $usesTrait
            ? $class::all()->filter(fn ($m) => ! $m->activeJournalEntry())->count()
            : $total;

        $this->line(sprintf(
            '  %-18s trait: %-3s rows: %-4d without journal: %d',
            class_basename($class), $usesTrait ? 'YES' : 'NO', $total, $unposted
        ));
    }

    $this->info('2) Account roles in config/accounting.php');
    foreach (config('accounting.accounts', []) as $role => $code) {
        $this->line(sprintf('  %-24s %-6s %s', $role, $code, ChartOfAccount::where('code', $code)->exists() ? 'ok' : 'MISSING in chart_of_accounts'));
    }

    $this->info('3) Journal entries by source');
    foreach (JournalEntry::selectRaw('reference_type, COUNT(*) c')->groupBy('reference_type')->get() as $row) {
        $this->line(sprintf('  %-22s %d', $row->reference_type ?? 'manual', $row->c));
    }

    $this->info('4) Payment accounts: stored balance vs ledger');
    foreach (PaymentAccount::with('chart')->get() as $pa) {
        $ledger = (float) JournalLine::where('account_id', $pa->chart_of_account_id)
            ->selectRaw('COALESCE(SUM(debit - credit), 0) as b')->value('b');

        $this->line(sprintf(
            '  %-20s COA: %-6s stored: %-14s ledger: %s',
            $pa->name, $pa->chart?->code ?? 'NONE', number_format($pa->current_balance, 2), number_format($ledger, 2)
        ));
    }
})->purpose('Check the payment account to journal connection');