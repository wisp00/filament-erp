<?php

namespace App\Filament\Resources\OperationalExpenses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OperationalExpensesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('expense_date', 'desc')
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex(),
                    
                TextColumn::make('expense_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('account.name')
                    ->label('Akun Biaya')
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Keterangan')
                    ->limit(40)
                    ->searchable(),

                TextColumn::make('paymentAccount.name')
                    ->label('Dibayar dari'),

                TextColumn::make('employee.name')
                    ->label('Karyawan')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR')
                    ->alignEnd()
                    ->sortable()
                    ->summarize(Sum::make()->label('Total')->money('IDR')),

                IconColumn::make('receipt_path')
                    ->label('Nota')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('account_id')
                    ->label('Akun Biaya')
                    ->relationship('account', 'name', fn ($query) => $query->where('type', 'expense')),

                SelectFilter::make('payment_account_id')
                    ->label('Dibayar dari')
                    ->relationship('paymentAccount', 'name'),

                Filter::make('period')
                    ->schema([
                        DatePicker::make('from')->label('Dari'),
                        DatePicker::make('until')->label('Sampai'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($q, $date) => $q->whereDate('expense_date', '>=', $date))
                        ->when($data['until'] ?? null, fn ($q, $date) => $q->whereDate('expense_date', '<=', $date))),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}