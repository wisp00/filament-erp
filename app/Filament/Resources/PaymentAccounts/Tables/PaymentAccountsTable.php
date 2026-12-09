<?php

namespace App\Filament\Resources\PaymentAccounts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PaymentAccountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('chart.code')->label('Kode COA'),
                TextColumn::make('name')->label('Nama'),
                TextColumn::make('type')->label('Tipe'),
                TextColumn::make('account_number')->label('Nomor Rekening'),
                TextColumn::make('account_holder')->label('Atas Nama'),
                TextColumn::make('current_balance')
                    ->money('IDR')->label('Saldo Saat Ini'),
                ToggleColumn::make('is_active'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
