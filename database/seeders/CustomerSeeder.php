<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['Toko Baju Trend', 'Majalaya, Bandung', '+6281112233445', 'sales@duniabenang.com', 'Pak Yanto'],
            ['Toko Mulia Abadi', 'Pasar Cipadu, Tangerang', '+6281223344556', 'order@kainmulia.co.id', 'Bu Siska'],
            ['Raja Tren', 'Jatinegara, Jakarta Timur', '+6281334455667', 'info@warnaindah.com', 'Ko Aseng'],
            ['Ompang Collection', 'Mangga Dua, Jakarta Pusat', '+6281445566778', 'sales@indokancing.co.id', 'Ibu Ratna'],
            ['Channel', 'Kapuk, Jakarta Barat', '+6281667788990', 'admin@kemas.com', 'Denny Kusuma'],
            ['Louis Vuitton Batipuah', 'Pasar Senen, Jakarta Pusat', '+6281990011223', 'kainkiloan.senen@gmail.com', 'Uda Tarjo'],
            ['Toko Trend Mandiri', 'Kebayoran Lama, Jakarta Selatan', '+6282001122334', 'order@tintamandiri.id', 'Rizal'],
            ['Tidak Mulia Group', 'Cikarang, Bekasi', '+6281889900112', 'sales@primazip.co.id', 'Hendra'],
            ['Gus Miftah Group', 'Cempaka Putih, Jakarta Pusat', '+6282334455667', 'kenarikaos@gmail.com', 'Pak Budi'],
            ['Woven JKT', 'Kalideres, Jakarta Barat', '+6282223344556', 'info@labelwoven.com', 'Sinta'],
        ];

        foreach ($customers as [$name, $address, $phone, $email, $contact]) {
            Customer::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'address' => $address, 'phone_number' => $phone, 'contact_person' => $contact]
            );
        }
    }
}
