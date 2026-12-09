<?php

namespace App\Filament\Resources\ChartOfAccounts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ChartOfAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Input')
                    ->schema([
                        Select::make('parent_account_id')
                            ->relationship('parent', 'code'),
                        TextInput::make('code')
                            ->unique()
                            ->required()
                            ->placeholder('e.g 1000')
                            ->maxLength(50),
                        TextInput::make('name')
                            ->required()
                            ->placeholder('e.g Kas & Bank')
                            ->maxLength(255),
                        Select::make('type')
                            ->options([
                                'asset' => 'Asset',
                                'liability' => 'Liability',
                                'equity' => 'Equity',
                                'cogs' => 'COGS',
                                'revenue' => 'Revenue',
                                'expense' => 'Expense',
                            ])
                            ->default('asset'),
                        Select::make('normal_balance')
                            ->options([
                                'debit' => 'Debit',
                                'credit' => 'Credit',
                            ])
                            ->required()
                            ->default('debit'),
                        Toggle::make('is_postable')
                            ->default(true)
                            ->offColor('danger')
                            ->onColor('success'),
                        Toggle::make('is_active')
                            ->default(true)
                            ->offColor('danger')
                            ->onColor('success'),
                        TextInput::make('description')
                            ->columnSpanFull(),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
