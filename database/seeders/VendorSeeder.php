<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            ['PT Dunia Benang', 'Majalaya, Bandung', '+6281112233445', 'sales@duniabenang.com', 'Pak Yanto'],
            ['Toko Kain Mulia Abadi', 'Pasar Cipadu, Tangerang', '+6281223344556', 'order@kainmulia.co.id', 'Bu Siska'],
            ['CV Warna Indah Sablon', 'Jatinegara, Jakarta Timur', '+6281334455667', 'info@warnaindah.com', 'Ko Aseng'],
            ['PT Indo Kancing Jaya', 'Mangga Dua, Jakarta Pusat', '+6281445566778', 'sales@indokancing.co.id', 'Ibu Ratna'],
            ['Supplier Plastik & Packaging Kemas', 'Kapuk, Jakarta Barat', '+6281667788990', 'admin@kemas.com', 'Denny Kusuma'],
            ['Grosir Kain Kiloan Murah', 'Pasar Senen, Jakarta Pusat', '+6281990011223', 'kainkiloan.senen@gmail.com', 'Uda Tarjo'],
            ['Tinta Plastisol Mandiri', 'Kebayoran Lama, Jakarta Selatan', '+6282001122334', 'order@tintamandiri.id', 'Rizal'],
            ['PT Prima Resleting Indonesia', 'Cikarang, Bekasi', '+6281889900112', 'sales@primazip.co.id', 'Hendra'],
            ['Toko Bahan Kaos Kenari', 'Cempaka Putih, Jakarta Pusat', '+6282334455667', 'kenarikaos@gmail.com', 'Pak Budi'],
            ['Pabrik Label Woven JKT', 'Kalideres, Jakarta Barat', '+6282223344556', 'info@labelwoven.com', 'Sinta'],
        ];

        foreach ($vendors as [$name, $address, $phone, $email, $contact]) {
            Vendor::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'address' => $address, 'phone_number' => $phone, 'contact_person' => $contact]
            );
        }
    }
}
