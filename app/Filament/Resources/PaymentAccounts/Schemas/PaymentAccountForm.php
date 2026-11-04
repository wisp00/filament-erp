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
                ->relationship('chart','code'),
                TextInput::make('name'),
                Select::make('type')
                ->options([
                    'cash'=>'Cash' ,
                    'bank'=>'Bank',
                    'credit_card'=>'Credit Card', 
                    'ewallet' =>'e-Wallet',
                    'giro'=>'Giro',
                    'piutang'=>'Hutang',
                ])
                ->default('cash'),
                TextInput::make('account_number')
                ->numeric(),
                TextInput::make('account_holder'),
                TextInput::make('current_balance')
                ->numeric()
                ->prefix('Rp. '),
                Toggle::make('is_active')
                ->onColor('success')
                ->offColor('danger')
                ->default(true),
            ]);
    }
}
