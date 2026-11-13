<?php

namespace App\Filament\Resources\OperationalExpenses\Schemas;

use App\Models\PaymentAccount;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class OperationalExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Biaya Operasional')
                ->description('Listrik, sewa, ongkir keluar, perlengkapan, dan biaya lain di luar pembelian bahan.')
                ->schema([
                    Hidden::make('created_by')
                        ->default(fn () => auth()->id()),

                    DatePicker::make('expense_date')
                        ->label('Tanggal')
                        ->default(now())
                        ->required(),

                    Select::make('account_id')
                        ->label('Akun Biaya')
                        ->relationship(
                            'account',
                            'name',
                            fn ($query) => $query
                                ->where('type', 'expense')
                                ->where('is_postable', true)
                                ->where('is_active', true)
                                ->orderBy('code'),
                        )
                        ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->code} — {$record->name}")
                        ->searchable(['code', 'name'])
                        ->preload()
                        ->required(),

                    Select::make('payment_account_id')
                        ->label('Dibayar dari')
                        ->relationship('paymentAccount', 'name', fn ($query) => $query->where('is_active', true))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->helperText(function (Get $get): ?string {
                            $account = PaymentAccount::find($get('payment_account_id'));

                            return $account
                                ? 'Saldo saat ini: Rp ' . number_format((float) $account->current_balance, 0, ',', '.')
                                : null;
                        })
                        ->required(),

                    TextInput::make('amount')
                        ->label('Jumlah')
                        ->numeric()
                        ->prefix('Rp')
                        ->minValue(0.01)
                        ->required(),

                    Select::make('employee_id')
                        ->label('Karyawan terkait (opsional)')
                        ->relationship('employee', 'name')
                        ->searchable()
                        ->preload(),

                    TextInput::make('description')
                        ->label('Keterangan')
                        ->maxLength(255)
                        ->columnSpanFull(),

                    FileUpload::make('receipt_path')
                        ->label('Foto / File Nota')
                        ->directory('receipts')
                        ->acceptedFileTypes(['image/*', 'application/pdf'])
                        ->maxSize(4096)
                        ->downloadable()
                        ->openable()
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}