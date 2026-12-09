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
                TextInput::make('name')->label('Nama')->placeholder('e.g Bank Mandiri, e-wallet Gopay')->required(),
                Select::make('type')->label('Tipe')
                    ->options([
                        'Cash'        => 'Cash',
                        'Bank'        => 'Bank',
                        'Credit_card' => 'Credit Card',
                        'e-wallet'     => 'e-Wallet',
                        'Giro'        => 'Giro',
                    ])
                    ->default('cash')
                    ->required(),
                TextInput::make('account_number')->label('No. Rekening')->placeholder('e.g 08126735222'),
                TextInput::make('account_holder')->label('Atas Nama')->placeholder('Atas nama rekening'),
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
