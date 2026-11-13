<?php

namespace App\Filament\Resources\OperationalExpenses;

use App\Filament\Resources\OperationalExpenses\Pages\CreateOperationalExpense;
use App\Filament\Resources\OperationalExpenses\Pages\EditOperationalExpense;
use App\Filament\Resources\OperationalExpenses\Pages\ListOperationalExpenses;
use App\Filament\Resources\OperationalExpenses\Pages\ViewOperationalExpense;
use App\Filament\Resources\OperationalExpenses\Schemas\OperationalExpenseForm;
use App\Filament\Resources\OperationalExpenses\Tables\OperationalExpensesTable;
use App\Filament\Resources\OperationalExpenses\Schemas\OperationalExpenseInfoList;
use App\Models\OperationalExpense;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class OperationalExpenseResource extends Resource
{
    protected static ?string $model = OperationalExpense::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedReceiptPercent;

    protected static string|UnitEnum|null $navigationGroup = 'Finance';

    protected static ?string $modelLabel = 'Biaya Operasional';

    protected static ?string $pluralModelLabel = 'Biaya Operasional';

    protected static ?string $recordTitleAttribute = 'description';

    public static function form(Schema $schema): Schema
    {
        return OperationalExpenseForm::configure($schema);
    }
    public static function infoList(Schema $schema): Schema
    {
        return OperationalExpenseInfoList::configure($schema);
    }
    public static function table(Table $table): Table
    {
        return OperationalExpensesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListOperationalExpenses::route('/'),
            'create' => CreateOperationalExpense::route('/create'),
            'view'   => ViewOperationalExpense::route('/{record}'),
            'edit'   => EditOperationalExpense::route('/{record}/edit'),
        ];
    }
}