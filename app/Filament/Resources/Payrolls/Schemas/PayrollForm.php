<?php

namespace App\Filament\Resources\Payrolls\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PayrollForm
{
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
                        ->afterStateUpdated(function ($state, Set $set, Get $get) {
                            $set('base_salary', (float) (Employee::find($state)?->salary ?? 0));
                            self::total($get, $set);
                        })
                        ->required(),

                    TextInput::make('period')
                        ->label('Periode (YYYY-MM)')
                        ->default(now()->format('Y-m'))
                        ->regex('/^\d{4}-(0[1-9]|1[0-2])$/')
                        ->unique(
                            ignoreRecord: true,
                            modifyRuleUsing: fn ($rule, Get $get) => $rule->where('employee_id', $get('employee_id')),
                        )
                        ->required(),

                    DatePicker::make('payment_date')
                        ->label('Tanggal Bayar')
                        ->default(now())
                        ->required(),

                    TextInput::make('base_salary')
                        ->label('Gaji Pokok')
                        ->numeric()->prefix('Rp')->default(0)->minValue(0)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::total($get, $set))
                        ->required(),

                    TextInput::make('production_wages')
                        ->label('Upah Produksi')
                        ->numeric()->prefix('Rp')->default(0)->minValue(0)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::total($get, $set))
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
                        ->required(),

                    TextInput::make('description')
                        ->label('Catatan')
                        ->maxLength(255)
                        ->columnSpanFull(),
                ])
                ->columns(3)
                ->columnSpanFull(),
        ]);
    }

    private static function total(Get $get, Set $set): void
    {
        $set('total_paid', round(
            (float) $get('base_salary') + (float) $get('production_wages')
            + (float) $get('bonus') - (float) $get('deductions'),
            2
        ));
    }
}