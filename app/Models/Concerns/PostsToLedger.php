<?php

namespace App\Models\Concerns;

use App\Models\JournalEntry;
use App\Services\JournalService;
use Illuminate\Support\Carbon;

trait PostsToLedger
{
    abstract public function ledgerReferenceType(): string;

    abstract public function ledgerDescription(): string;

    /** @return array<int, array{account_id:int, debit?:float, credit?:float}> */
    abstract public function ledgerLines(): array;

    public static function bootPostsToLedger(): void
    {
        static::created(fn ($m) => $m->postToLedger());

        static::updating(function ($m) {
            if ($m->ledgerFieldsChanged()) {
                $m->reverseFromLedger('data diubah');
            }
        });
        static::updated(fn ($m) => $m->postToLedger());

        static::deleting(fn ($m) => $m->reverseFromLedger('data dihapus'));
    }

    protected function ledgerDateColumn(): string
    {
        return 'payment_date';
    }

    protected function ledgerAmountColumn(): string
    {
        return 'amount';
    }

    protected function ledgerExtraColumns(): array
    {
        return [];
    }

    public function postToLedger(): ?JournalEntry
    {
        if ($this->activeJournalEntry()) {
            return null;
        }

        return app(JournalService::class)->post(
            Carbon::parse($this->{$this->ledgerDateColumn()})->toDateString(),
            $this->ledgerDescription(),
            $this->ledgerLines(),
            $this->ledgerReferenceType(),
            (int) $this->getKey(),
        );
    }

    public function reverseFromLedger(string $reason): void
    {
        if ($entry = $this->activeJournalEntry()) {
            app(JournalService::class)->reverse($entry, $reason);
        }
    }

    public function activeJournalEntry(): ?JournalEntry
    {
        return JournalEntry::query()
            ->where('reference_type', $this->ledgerReferenceType())
            ->where('reference_id', $this->getKey())
            ->whereNull('reverses_entry_id')
            ->whereDoesntHave('reversal')
            ->first();
    }

    protected function ledgerFieldsChanged(): bool
    {
        $date = $this->ledgerDateColumn();

        if ((string) ($this->attributes['payment_type'] ?? '') !== (string) ($this->getOriginal('payment_type') ?? '')
            || (int) ($this->attributes['payment_account_id'] ?? 0) !== (int) $this->getOriginal('payment_account_id')
            || Carbon::parse($this->{$date})->toDateString() !== Carbon::parse($this->getOriginal($date))->toDateString()) {
            return true;
        }

        foreach ([$this->ledgerAmountColumn(), ...$this->ledgerExtraColumns()] as $column) {
            $new = $this->{$column};
            $old = $this->getOriginal($column);

            $differs = is_numeric($new) && is_numeric($old)
                ? round((float) $new, 2) !== round((float) $old, 2)
                : (string) $new !== (string) $old;

            if ($differs) {
                return true;
            }
        }

        return false;
    }
}
