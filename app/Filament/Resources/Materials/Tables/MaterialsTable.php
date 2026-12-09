<?php

namespace App\Filament\Resources\Materials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('name')
                    ->label('Nama Bahan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('code')
                    ->label('Kode Bahan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('uom')
                    ->label('Tipe Pengukur'),
                TextColumn::make('stock_on_hand')->label('Qty')
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Kategori Bahan')
                    ->sortable(),
                TextColumn::make('material_type')
                    ->label('Tipe Material'),
                TextColumn::make('variety')
                    ->label('Variasi'),
                TextColumn::make('color')
                    ->label('Warna'),
                // TextColumn::make('gsm')
                // ->label('GSM / Gramasi'),
                // TextColumn::make('min_stock')
                // ->label('Minimal Stok')
                // ->numeric(decimalPlaces:2),
                // ToggleColumn::make('is_active')
                // ->label('Active Status')
                // ->onColor('success')
                // ->offColor('danger'),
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
                SelectFilter::make('code'),
                SelectFilter::make('category')
                    ->options([
                        'bahan' => 'Bahan',
                        'kancing' => 'Kancing',
                        'benang' => 'Benang',
                    ]),
                SelectFilter::make('is_active')
                    ->label('Active Status')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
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
