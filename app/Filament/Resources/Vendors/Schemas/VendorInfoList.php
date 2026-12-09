<?php

namespace App\Filament\Resources\Vendors\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VendorInfoList
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Karyawan')
                ->schema([
                    TextEntry::make('name')->label('Nama'),
                    TextEntry::make('address')->label('Alamat'),
                    TextEntry::make('phone_number')->label('Nomor HP'),
                    TextEntry::make('email')->label('Email'),
                    TextEntry::make('contact_person')->label('PIC'),
                ])->columns(2)->columnSpanFull(),
        ]);
    }
}
