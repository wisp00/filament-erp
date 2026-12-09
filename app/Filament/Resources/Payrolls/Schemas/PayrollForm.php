<?php

namespace App\Filament\Resources\Payrolls\Schemas;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PaymentAccount;
use App\Models\ProductionTask;
use App\Support\ChartPeriod;
use Carbon\CarbonImmutable;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class PayrollForm
{
    private const PERIOD_REGEX = '/^\d{4}-(0[1-9]|1[0-2])$/';

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Gaji')
                ->schema([
                    Hidden::make('created_by')->default(fn () => auth()->id()),

                    Select::make('employee_id')
                        ->label('Karyawan')
                        ->relationship('employee', 'name', fn ($query) => $query->where('is_active', true))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->disabledOn('edit')
                        ->afterStateUpdated(function ($state, Set $set, Get $get, ?Model $record) {
                        $set('base_salary', self::remainingBase((int) $state, $get('period')));
                        self::refreshTasks($get, $set, $record?->getKey());
                        })
                        ->required(),

                    TextInput::make('period')
                        ->label('Periode (YYYY-MM)')
                        ->default(fn () => now(ChartPeriod::TZ)->format('Y-m'))
                        ->regex(self::PERIOD_REGEX)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set, ?Model $record) {
                            if (! $record) {
                                $set('base_salary', self::remainingBase((int) $get('employee_id'), $get('period')));
                            }

                            self::refreshTasks($get, $set, $record?->getKey());
                        })
                        ->required(),

                    DatePicker::make('payment_date')
                        ->label('Tanggal Bayar')
                        ->default(fn () => now(ChartPeriod::TZ))
                        ->required(),

                    TextInput::make('base_salary')
                        ->label('Gaji Pokok')
                        ->numeric()->prefix('Rp')->default(0)->minValue(0)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::total($get, $set))
                        ->helperText(function (Get $get, ?Model $record): ?string {
                            $paid = self::basePaid((int) $get('employee_id'), $get('period'), $record?->getKey());

                            return $paid > 0
                                ? 'Gaji pokok periode ini sudah dibayar di slip lain: Rp ' . number_format($paid, 0, ',', '.')
                                : null;
                        })
                        ->required(),

                    TextInput::make('production_wages')
                        ->label('Upah Produksi')
                        ->numeric()->prefix('Rp')->default(0)->minValue(0)
                        ->readOnly(fn (Get $get) => self::selectedIds($get) !== [])
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::total($get, $set))
                        ->helperText(function (Get $get, string $operation): string {
                            $count = count(self::selectedIds($get));

                            if ($count === 0) {
                                return 'Tidak ada tugas produksi dipilih. Isi manual bila perlu.';
                            }

                            return "Dari {$count} tugas produksi" . ($operation === 'create' ? ' yang belum dibayar' : '');
                        })
                        ->required(),

                    TextInput::make('bonus')
                        ->label('Bonus')
                        ->numeric()->prefix('Rp')->default(0)->minValue(0)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::total($get, $set))
                        ->required(),

                    TextInput::make('deductions')
                        ->label('Potongan')
                        ->numeric()->prefix('Rp')->default(0)->minValue(0)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::total($get, $set))
                        ->required(),

                    TextInput::make('total_paid')
                        ->label('Total Dibayar')
                        ->numeric()->prefix('Rp')->default(0)
                        ->readOnly()->dehydrated(),

                    Select::make('payment_method')
                        ->label('Metode')
                        ->options([
                            'cash'          => 'Tunai',
                            'bank_transfer' => 'Transfer Bank',
                            'ewallet'       => 'E-Wallet',
                        ])
                        ->required(),

                    Select::make('payment_account_id')
                        ->label('Dibayar dari')
                        ->relationship('paymentAccount', 'name', fn ($query) => $query->where('is_active', true))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->helperText(function (Get $get): ?string {
                            $paymentAccount = PaymentAccount::find($get('payment_account_id'));

                            return $paymentAccount
                                ? 'Saldo: Rp. ' . number_format((float) $paymentAccount->current_balance, 0, ',', '.')
                                : null;
                        }),

                    TextInput::make('description')
                        ->label('Catatan')
                        ->maxLength(255)
                        ->columnSpanFull(),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Section::make('Tugas Produksi (Upah Borongan)')
                ->description('Tugas yang belum masuk slip gaji mana pun, sampai akhir periode yang dipilih. Tugas yang terlambat diinput tetap muncul di sini.')
                ->visible(fn (Get $get) => filled($get('employee_id')))
                ->columnSpanFull()
                ->schema([
                    CheckboxList::make('task_ids')
                        ->hiddenLabel()
                        ->options(fn (Get $get, ?Model $record) => self::taskOptions((int) $get('employee_id'), $get('period'), $record?->getKey()))
                        ->bulkToggleable()
                        ->searchable()
                        ->columns(1)
                        ->live()
                        ->dehydrated(false)
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::applyWages($get, $set, self::selectedIds($get)))
                        ->helperText(fn (Get $get, ?Model $record) => self::taskOptions((int) $get('employee_id'), $get('period'), $record?->getKey()) === []
                            ? 'Tidak ada tugas produksi yang belum dibayar untuk karyawan ini.'
                            : 'Tugas yang dicentang akan dikunci di form Order Produksi setelah slip gaji disimpan.'),
                ]),
        ]);
    }

    /**
     * Unpaid tasks of the employee up to the end of the period,
     * plus (when editing) the tasks already attached to this payroll.
     *
     * @return array<int, string> task id => label
     */
    public static function taskOptions(?int $employeeId, ?string $period, ?int $payrollId = null): array
    {
        if (! $employeeId || ! $period || ! preg_match(self::PERIOD_REGEX, $period)) {
            return [];
        }

        $before = CarbonImmutable::parse($period . '-01', ChartPeriod::TZ)->endOfMonth()->addDay()->toDateString();

        return ProductionTask::query()
            ->with('productionOrder')
            ->where('employee_id', $employeeId)
            ->where(function ($query) use ($payrollId, $before) {
                $query->where(fn ($unpaid) => $unpaid->whereNull('payroll_id')->where('task_date', '<', $before));

                if ($payrollId) {
                    $query->orWhere('payroll_id', $payrollId);
                }
            })
            ->orderBy('task_date')
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn (ProductionTask $task) => [$task->id => $task->summaryLabel()])
            ->all();
    }

    /** Re-select tasks after the employee or period changed. */
    public static function refreshTasks(Get $get, Set $set, int|string|null $payrollId = null): void
    {
        $keys = array_keys(self::taskOptions((int) $get('employee_id'), $get('period'), $payrollId ? (int) $payrollId : null));

        // Create: select everything available. Edit: keep only what is still available.
        $selected = $payrollId
            ? array_values(array_intersect(self::selectedIds($get), $keys))
            : $keys;

        $set('task_ids', $selected);

        self::applyWages($get, $set, $selected);
    }

    public static function applyWages(Get $get, Set $set, array $ids): void
    {
        $wages = $ids === [] ? 0.0 : (float) ProductionTask::query()->whereIn('id', $ids)->sum('total_amount');

        $set('production_wages', $wages);
        self::total($get, $set, $wages);
    }

    private static function total(Get $get, Set $set, ?float $wages = null): void
    {
        $set('total_paid', round(
            (float) $get('base_salary') + ($wages ?? (float) $get('production_wages'))
            + (float) $get('bonus') - (float) $get('deductions'),
            2
        ));
    }

        /** Base salary already paid on other slips of this employee in this period. */
    public static function basePaid(?int $employeeId, ?string $period, ?int $ignorePayrollId = null): float
    {
        if (! $employeeId || ! $period || ! preg_match(self::PERIOD_REGEX, $period)) {
            return 0.0;
        }

        return (float) Payroll::query()
            ->where('employee_id', $employeeId)
            ->where('period', $period)
            ->when($ignorePayrollId, fn ($query) => $query->whereKeyNot($ignorePayrollId))
            ->sum('base_salary');
    }

    /** Monthly salary minus what earlier slips of the period already paid (never below 0). */
    public static function remainingBase(?int $employeeId, ?string $period, ?int $ignorePayrollId = null): float
    {
        if (! $employeeId) {
            return 0.0;
        }

        $salary = (float) (Employee::find($employeeId)?->salary ?? 0);

        return max(0.0, $salary - self::basePaid($employeeId, $period, $ignorePayrollId));
    }

    /** @return array<int, int> */
    public static function selectedIds(Get $get): array
    {
        return array_map('intval', (array) $get('task_ids'));
    }

    /** Initial state for CreatePayroll when ?employee_id= is in the URL. */
    public static function defaultsFor(int $employeeId, string $period): array
    {
        $ids = array_keys(self::taskOptions($employeeId, $period));
        $wages = $ids === [] ? 0.0 : (float) ProductionTask::query()->whereIn('id', $ids)->sum('total_amount');
        $base = self::remainingBase($employeeId, $period);

        return [
            'employee_id'      => $employeeId,
            'period'           => $period,
            'base_salary'      => $base,
            'production_wages' => $wages,
            'task_ids'         => $ids,
            'total_paid'       => round($base + $wages, 2),
        ];
    }
}