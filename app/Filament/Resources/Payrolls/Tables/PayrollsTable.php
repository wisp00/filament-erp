<?php

namespace App\Filament\Resources\Payrolls\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PayrollsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')->label('No.')->rowIndex()->sortable(),
                TextColumn::make('employee.name')->label('Karyawan')->searchable(),
                TextColumn::make('period')->label('Periode')->sortable(),
                TextColumn::make('payment_date')->label('Tanggal Bayar')->date()->sortable(),
                TextColumn::make('total_paid')->label('Total Dibayar')->money('IDR')->sortable(),
                TextColumn::make('payment_method')->label('Metode Bayar')->sortable(),
                
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
