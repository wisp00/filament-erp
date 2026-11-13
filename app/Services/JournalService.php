<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\PaymentAccount;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class JournalService
{
    /** @var array<string,int> code => chart_of_accounts.id, cached per instance */
    private array $ids = [];

    /** Resolve an account role from config/accounting.php to a chart_of_accounts id. */
    public function account(string $role): int
    {
        $code = config("accounting.accounts.{$role}")
            ?? throw new RuntimeException("Peran akun '{$role}' belum diatur di config/accounting.php.");

        return $this->ids[$code] ??= (int) (ChartOfAccount::where('code', $code)->value('id')
            ?? throw new RuntimeException("Akun kode {$code} (peran: {$role}) belum ada di Chart of Accounts."));
    }

    /**
     * Post a balanced journal entry. Lines: [['account_id'=>, 'debit'=>, 'credit'=>, 'description'=>]].
     * Lines where both sides are zero are dropped (e.g. no tax, no discount).
     */
    public function post(
        string $date,
        string $description,
        array $lines,
        ?string $refType = null,
        ?int $refId = null,
        ?int $reversesId = null,
    ): JournalEntry {
        $lines = collect($lines)
            ->map(fn ($l) => [
                'account_id'  => (int) $l['account_id'],
                'debit'       => round((float) ($l['debit'] ?? 0), 2),
                'credit'      => round((float) ($l['credit'] ?? 0), 2),
                'description' => $l['description'] ?? null,
            ])
            ->filter(fn ($l) => $l['debit'] > 0 || $l['credit'] > 0)
            ->values()
            ->all();

        $this->assertBalanced($lines);

        return DB::transaction(function () use ($date, $description, $lines, $refType, $refId, $reversesId) {
            $entry = JournalEntry::create([
                'number'            => 'TMP-' . Str::uuid(),
                'entry_date'        => $date,
                'description'       => $description,
                'reference_type'    => $refType,
                'reference_id'      => $refId,
                'reverses_entry_id' => $reversesId,
                'created_by'        => auth()->id(),
            ]);

            $entry->lines()->createMany($lines);
            $this->finalize($entry->load('lines'));

            return $entry;
        });
    }

    /** Give the entry its final number and move payment-account balances. */
    public function finalize(JournalEntry $entry): void
    {
        $entry->update([
            'number' => sprintf('JE-%s-%05d', Carbon::parse($entry->entry_date)->format('Ym'), $entry->id),
        ]);

        $this->applyBalances($entry);
    }

    /** current_balance of a payment account follows the debit/credit of its COA account. */
    public function applyBalances(JournalEntry $entry): void
    {
        foreach ($entry->lines as $line) {
            $delta = round((float) $line->debit - (float) $line->credit, 2);

            if ($delta !== 0.0) {
                PaymentAccount::where('chart_of_account_id', $line->account_id)
                    ->increment('current_balance', $delta);
            }
        }
    }

    /** Create the opposite entry. The original stays; the pair cancels out. */
    public function reverse(JournalEntry $entry, string $reason): JournalEntry
    {
        return DB::transaction(function () use ($entry, $reason) {
            $entry = JournalEntry::with('lines')->lockForUpdate()->findOrFail($entry->id);

            if ($entry->reverses_entry_id) {
                throw new RuntimeException('Ini sudah jurnal pembalik.');
            }

            if ($entry->reversal()->exists()) {
                throw new RuntimeException('Jurnal ini sudah dibalik.');
            }

            return $this->post(
                now()->toDateString(),
                "Pembalik {$entry->number}: {$reason}",
                $entry->lines->map(fn ($l) => [
                    'account_id'  => $l->account_id,
                    'debit'       => $l->credit,
                    'credit'      => $l->debit,
                    'description' => $l->description,
                ])->all(),
                $entry->reference_type,
                $entry->reference_id,
                $entry->id,
            );
        });
    }

    /** Every line has exactly one side above zero, at least two lines, debit total = credit total. */
    public function assertBalanced(array $lines): void
    {
        if (count($lines) < 2) {
            throw new RuntimeException('Jurnal minimal punya 2 baris.');
        }

        $debit = 0;
        $credit = 0;

        foreach ($lines as $i => $line) {
            $d = (int) round((float) ($line['debit'] ?? 0) * 100);
            $c = (int) round((float) ($line['credit'] ?? 0) * 100);

            if (($d > 0) === ($c > 0)) {
                throw new RuntimeException('Baris ' . ($i + 1) . ': isi salah satu saja, debit atau kredit (harus lebih dari 0).');
            }

            $debit += $d;
            $credit += $c;
        }

        if ($debit !== $credit) {
            throw new RuntimeException(sprintf(
                'Jurnal tidak seimbang: debit %s, kredit %s.',
                number_format($debit / 100, 2, ',', '.'),
                number_format($credit / 100, 2, ',', '.'),
            ));
        }
    }
}