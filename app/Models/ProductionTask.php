<?php

namespace App\Models;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\ProductionOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use App\Support\ChartPeriod;

class ProductionTask extends Model
{
    protected $fillable = [
        'production_order_id',
        'employee_id',
        'task_type',
        'quantity',
        'rate',
        'total_amount',
        'task_date',
        'payroll_id',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'rate' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'task_date' => 'date',
        ];
    }

    public function productionOrder(): BelongsTo
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }
    public function summaryLabel(): string
    {
        $order = str_pad((string) ($this->productionOrder?->order_number ?? $this->production_order_id), 4, '0', STR_PAD_LEFT);

        return sprintf(
            'PO-%s · %s · %s · %s pcs × %s = %s',
            $order,
            $this->task_type,
            Carbon::parse($this->task_date)->format('d M Y'),
            number_format((float) $this->quantity, 0, ',', '.'),
            ChartPeriod::rupiah($this->rate),
            ChartPeriod::rupiah($this->total_amount),
        );
    }
}