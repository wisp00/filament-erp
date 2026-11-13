<?php

namespace App\Models;

use App\Models\Concerns\PostsToLedger;
use App\Models\PaymentAccount;
use App\Services\JournalService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchasePayment extends Model
{
    use PostsToLedger;

    protected $fillable = [
        'purchase_id',
        'payment_account_id',
        'amount',
        'payment_method',
        'reference',
        'payment_date',
        'note',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount'       => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(PaymentAccount::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function ledgerReferenceType(): string
    {
        return 'purchase_payment';
    }

    public function ledgerDescription(): string
    {
        return 'Pembayaran pembelian ' . $this->purchase?->purchase_number;
    }

    public function ledgerLines(): array
    {
        $cash = PaymentAccount::findOrFail($this->payment_account_id)->chart_of_account_id;

        return [
            ['account_id' => app(JournalService::class)->account('accounts_payable'), 'debit' => $this->amount],
            ['account_id' => $cash, 'credit' => $this->amount],
        ];
    }
}