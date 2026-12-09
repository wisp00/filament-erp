<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerInfoList
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Customer')
                ->schema([
                    TextEntry::make('name')->label('Nama'),
                    TextEntry::make('address')->label('Alamat'),
                    TextEntry::make('phone_number')->label('Nomor HP'),
                    TextEntry::make('email')->label('Email'),
                    TextEntry::make('contact_person')->label('PIC'),
                    TextEntry::make('is_active')->label('Status Aktif Pelanggan'),
                ])->columns(2)->columnSpanFull(),
        ]);
    }
}
