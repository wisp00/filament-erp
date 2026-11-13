<?php

namespace App\Models;

use App\Models\ChartOfAccount;
use App\Models\Employee;
use App\Models\PaymentAccount;
use App\Models\User;
use App\Models\Concerns\PostsToLedger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperationalExpense extends Model
{
    use PostsToLedger; 

    protected $fillable = 
    [
        'expense_date',
        'account_id',
        'payment_account_id',
        'amount',
        'description',
        'receipt_path',
        'employee_id',
        'created_by,',
    ];

    protected function casts():array{
        return[
            'amount'=>'decimal:2',
            'expense_date'=>'datetime',
        ];
    }

    public function account():BelongsTo{
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function paymentAccount():BelongsTo{
        return $this->belongsTo(PaymentAccount::class);
    }

    public function employee():BelongsTo{
        return $this->belongsTo(Employee::class);
    }

    public function creator():BelongsTo{
        return $this->belongsTo(User::class, 'created_by');
    }
    public function ledgerReferenceType(): string
    {
        return 'operational_expense';
    }

    public function ledgerDescription(): string
    {
        return 'Biaya: ' . ($this->description ?: $this->account?->name);
    }

    public function ledgerLines(): array
    {
        $cash = PaymentAccount::findOrFail($this->payment_account_id)->chart_of_account_id;

        return [
            ['account_id' => $this->account_id, 'debit' => $this->amount],
            ['account_id' => $cash, 'credit' => $this->amount],
        ];
    }

    protected function ledgerDateColumn(): string
    {
        return 'expense_date';
    }

    protected function ledgerExtraColumns(): array
    {
        return ['account_id']; 
    }

}

