<?php

namespace App\Models;

use App\Models\Concerns\PostsToLedger;
use App\Models\Employee;
use App\Models\PaymentAccount;
use App\Models\Payroll;
use App\Models\ProductionTask;
use App\Models\User;
use App\Services\JournalService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        return $this->hasMany(ProductionTask::class);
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
    }

    public function ledgerReferenceType(): string { return 'payroll'; }

    public function ledgerDescription(): string
    {
        return "Gaji {$this->employee?->name} periode {$this->period}";
    }

    public function ledgerLines(): array
    {
        $j    = app(JournalService::class);
        $cash = PaymentAccount::findOrFail($this->payment_account_id)->chart_of_account_id;

        return [
            ['account_id' => $j->account('salary_expense'), 'debit' => (float) $this->base_salary + (float) $this->bonus],
            ['account_id' => $j->account('production_wage_expense'), 'debit' => $this->production_wages],
            ['account_id' => $j->account('salary_expense'), 'credit' => $this->deductions],
            ['account_id' => $cash, 'credit' => $this->total_paid],
        ];
    }

    protected function ledgerAmountColumn(): string {
        return 'total_paid'; 
    }

    protected function ledgerExtraColumns(): array
    {
        return ['base_salary', 'production_wages', 'bonus', 'deductions'];
    }

}