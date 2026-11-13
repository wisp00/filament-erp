<?php

namespace App\Models;

use App\Models\PaymentAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\PostsToLedger;
use App\Services\JournalService;

class SalePayment extends Model
{
    
    use PostsToLedger;
    protected $fillable = [
        'sale_id',
        'payment_account_id',
        'amount',
        'payment_date',
        'payment_type',
        'payment_method',
        'reference',
        'note'
    ];

    protected function casts() : array
    {
        return [
        'amount' => 'decimal:2',
        'payment_date' => 'date', 
        ];
    }

    public function sale() : BelongsTo
    {
        return $this->belongsTo(Sale::class); 
    }

    public function paymentAccount() : BelongsTo
    {
        return $this->belongsTo(PaymentAccount::class); 
    }
    
    public function ledgerReferenceType(): string
    {
        return 'sale_payment';
    }

    public function ledgerDescription(): string
    {
        $label = $this->payment_type === 'refund' ? 'Refund' : 'Pembayaran';

        return "{$label} penjualan " . $this->sale?->sku;
    }

    public function ledgerLines(): array
    {
        $cash = PaymentAccount::findOrFail($this->payment_account_id)->chart_of_account_id;
        $ar   = app(JournalService::class)->account('accounts_receivable');

        return $this->payment_type === 'refund'
            ? [['account_id' => $ar, 'debit' => $this->amount], ['account_id' => $cash, 'credit' => $this->amount]]
            : [['account_id' => $cash, 'debit' => $this->amount], ['account_id' => $ar, 'credit' => $this->amount]];
    }
}
