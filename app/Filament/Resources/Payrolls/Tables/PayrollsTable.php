<?php

namespace App\Filament\Resources\Payrolls\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PayrollsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.name')->label('Karyawan'),
                TextColumn::make('period')->label('Periode'),
                TextColumn::make('payment_date')->label('Tanggal Bayar')->date(),
                TextColumn::make('total_paid')->label('Total Dibayar')->money('idr'),
                TextColumn::make('payment_method')->label('Metode Bayar'),
                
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
