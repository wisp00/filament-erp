<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmployeeInfoList
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Karyawan')
                ->schema([
                    TextEntry::make('name')->label('Nama'),
                    TextEntry::make('position')->label('Posisi'),
                    TextEntry::make('gender')->label('Jenis Kelamin'),
                    TextEntry::make('phone_number')->label('Nomor HP'),
                    TextEntry::make('address')->label('Alamat'),
                    TextEntry::make('join_date')->label('Tanggal Masuk')->date('d M Y'),
                    TextEntry::make('end_date')->label('Tanggal Keluar')->date('d M Y'),
                    TextEntry::make('is_active')->label('Status Aktif Pelanggan'),
                ])->columns(2)->columnSpanFull(),
        ]);
    }
}
