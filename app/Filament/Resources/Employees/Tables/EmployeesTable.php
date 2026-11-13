<?php

namespace App\Filament\Resources\Employees\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->searchable()
                ->sortable(),
                TextColumn::make('position')
                ->sortable(),
                TextColumn::make('gender')
                ->label('Gender')
                ->sortable(),
                TextColumn::make('email')
                ->label('Email Address'),
                TextColumn::make('phone_number')
                ->label('Phone Number'),
                TextColumn::make('join_date')
                ->date('d/m/Y')
                ->label('Tgl Masuk')
                ->sortable(),
                TextColumn::make('end_date')
                ->date('d/m/Y')
                ->label('Tgl Keluar')
                ->sortable(),
                TextColumn::make('salary')
                    ->label('Gaji Pokok')
                    ->money('IDR')
                    ->numeric(decimalPlaces:2)
                    ->sortable(),
                TextColumn::make('address')
                ->label('Address'),
                ToggleColumn::make('is_active')
                    ->label('Active Status')
                    ->onColor('success')
                    ->offColor('danger'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('position'),
                SelectFilter::make('is_active')
                    ->label('Active Status')
                    ->options([
                        '1'=> 'Active',
                        '0'=>'Inactive',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
