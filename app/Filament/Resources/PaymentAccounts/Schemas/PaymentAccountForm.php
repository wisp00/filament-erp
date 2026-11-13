<?php

namespace App\Filament\Resources\PaymentAccounts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PaymentAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('chart_of_account_id')
                    ->label('Akun COA')
                    ->relationship('chart', 'name', fn ($query) => $query->where('type', 'asset')->where('is_postable', true)->orderBy('code'))
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->code} — {$record->name}")
                    ->searchable(['code', 'name'])
                    ->preload()
                    ->required(),
                TextInput::make('name')->label('Nama')->required(),
                Select::make('type')
                    ->options([
                        'cash'        => 'Cash',
                        'bank'        => 'Bank',
                        'credit_card' => 'Credit Card',
                        'ewallet'     => 'e-Wallet',
                        'giro'        => 'Giro',
                    ])
                    ->default('cash')
                    ->required(),
                TextInput::make('account_number')->label('No. Rekening'),   // not ->numeric(): it strips leading zeros
                TextInput::make('account_holder')->label('Atas Nama'),
                TextInput::make('current_balance')
                    ->label('Saldo')
                    ->prefix('Rp')
                    ->numeric()
                    ->default(0)
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Berubah otomatis dari jurnal. Untuk saldo awal, buat Jurnal Manual: Debit akun ini, Kredit Modal Pemilik.'),
                Toggle::make('is_active')->default(true),
            ]);
    }
}
