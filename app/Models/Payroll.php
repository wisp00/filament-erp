<?php

namespace App\Models;

use App\Models\Concerns\PostsToLedger;
use App\Services\JournalService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Payroll extends Model
{
    use PostsToLedger;

    protected $fillable = [
        'employee_id',
        'period',
        'payment_date',
        'base_salary',
        'production_wages',
        'bonus',
        'deductions',
        'total_paid',
        'payment_method',
        'payment_account_id',
        'description',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'base_salary' => 'decimal:2',
            'production_wages' => 'decimal:2',
            'bonus' => 'decimal:2',
            'deductions' => 'decimal:2',
            'total_paid' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function productionTasks(): HasMany
    {
        return $this->hasMany(ProductionTask::class, 'payroll_id');
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(PaymentAccount::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Payroll $p) {
            $p->total_paid = round(
                (float) $p->base_salary + (float) $p->production_wages + (float) $p->bonus - (float) $p->deductions, 2
            );
        });

        // Release the piece-rate tasks so they unlock and can be paid on another slip.
        static::deleting(function (Payroll $p) {
            $p->productionTasks()->update(['payroll_id' => null]);
        });
    }

    // ------------------------------------------------------------------
    // Piece-rate (ProductionTask) linking
    // ------------------------------------------------------------------

    /** Create the slip and lock the chosen tasks to it, in one transaction. */
    public static function createWithTasks(array $data, array $taskIds): static
    {
        return DB::transaction(function () use ($data, $taskIds) {
            $taskIds = array_map('intval', $taskIds);

            $tasks = $taskIds === [] ? collect() : ProductionTask::query()
                ->whereIn('id', $taskIds)
                ->where('employee_id', $data['employee_id'])
                ->whereNull('payroll_id')
                ->lockForUpdate()
                ->get(['id', 'total_amount']);

            // Wages always come from the tasks actually claimed, never from the browser.
            // With no tasks selected, the typed amount is kept (manual slip).
            $data['production_wages'] = $tasks->isNotEmpty()
                ? (float) $tasks->sum('total_amount')
                : (float) ($data['production_wages'] ?? 0);

            $payroll = static::create($data);   // saving hook sets total_paid; ledger posts here

            if ($tasks->isNotEmpty()) {
                ProductionTask::query()
                    ->whereIn('id', $tasks->pluck('id'))
                    ->update(['payroll_id' => $payroll->id]);
            }

            return $payroll;
        });
    }

    /** Sync the task selection and save the slip once (a single journal reverse + repost). */
    public function updateWithTasks(array $data, array $taskIds): static
    {
        return DB::transaction(function () use ($data, $taskIds) {
            $taskIds = array_map('intval', $taskIds);
            $hadTasks = $this->productionTasks()->exists();

            $this->productionTasks()->whereNotIn('id', $taskIds)->update(['payroll_id' => null]);
            $this->claimTasks($taskIds);

            // Slips made before this feature have no linked tasks: keep their stored amount
            // unless the user actually picks tasks.
            $data['production_wages'] = ($hadTasks || $taskIds !== [])
                ? (float) $this->productionTasks()->sum('total_amount')
                : (float) ($data['production_wages'] ?? $this->production_wages);

            $this->update($data);

            return $this;
        });
    }

    public function attachTasks(array $taskIds): int
    {
        return DB::transaction(function () use ($taskIds) {
            $count = $this->claimTasks(array_map('intval', $taskIds));
            $this->recalculateProductionWages();

            return $count;
        });
    }

    public function detachTasks(array $taskIds): int
    {
        return DB::transaction(function () use ($taskIds) {
            $count = $this->productionTasks()
                ->whereIn('id', array_map('intval', $taskIds))
                ->update(['payroll_id' => null]);

            $this->recalculateProductionWages();

            return $count;
        });
    }

    public function recalculateProductionWages(): void
    {
        $this->production_wages = (float) $this->productionTasks()->sum('total_amount');
        $this->save();   // saving hook recalculates total_paid; trait reverses + reposts the journal
    }

    protected function claimTasks(array $taskIds): int
    {
        if ($taskIds === []) {
            return 0;
        }

        return ProductionTask::query()
            ->whereIn('id', $taskIds)
            ->where('employee_id', $this->employee_id)
            ->whereNull('payroll_id')
            ->update(['payroll_id' => $this->id]);
    }

    // ------------------------------------------------------------------
    // Ledger
    // ------------------------------------------------------------------

    public function ledgerReferenceType(): string
    {
        return 'payroll';
    }

    public function ledgerDescription(): string
    {
        return "Gaji {$this->employee?->name} periode {$this->period} (dibayar {$this->payment_date?->format('d M Y')})";
    }

    public function ledgerLines(): array
    {
        $j = app(JournalService::class);
        $cash = PaymentAccount::findOrFail($this->payment_account_id)->chart_of_account_id;

        return [
            ['account_id' => $j->account('salary_expense'), 'debit' => (float) $this->base_salary + (float) $this->bonus],
            ['account_id' => $j->account('production_wage_expense'), 'debit' => $this->production_wages],
            ['account_id' => $j->account('salary_expense'), 'credit' => $this->deductions],
            ['account_id' => $cash, 'credit' => $this->total_paid],
        ];
    }

    protected function ledgerAmountColumn(): string
    {
        return 'total_paid';
    }

    protected function ledgerExtraColumns(): array
    {
        return ['base_salary', 'production_wages', 'bonus', 'deductions'];
    }
}
