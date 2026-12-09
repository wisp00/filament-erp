<?php

namespace App\Filament\Resources\Vendors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VendorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Vendor')
                    ->schema([
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('address'),
                        TextInput::make('phone_number'),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email(),
                        TextInput::make('contact_person')
                            ->required(),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
