<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['Agus Supriyadi', 'Mandor Konveksi', 'male', 'agus.supriyadi@gmail.com', '+6281234567890', 'Pinang Ranti, Jakarta Timur', '2024-01-10', 6500000, true],
            ['Siti Aminah', 'Tukang Jahit', 'female', 'siti.aminah@gmail.com', '+6281298765432', 'Meruya Selatan, Jakarta Barat', '2024-02-15', 3500000, true],
            ['Budi Santoso', 'Tukang Potong', 'male', 'budi.santoso@gmail.com', '+6281312345678', 'Cengkareng, Jakarta Barat', '2024-03-01', 4000000, true],
            ['Rina Melati', 'QC Inspector', 'female', 'rina.melati@gmail.com', '+6285271352926', 'Tebet, Jakarta Selatan', '2024-04-12', 4500000, true],
            ['Ahmad Fauzi', 'Tukang Sablon', 'male', 'ahmad.fauzi@gmail.com', '+6285712345678', 'Kebayoran Lama, Jakarta Selatan', '2024-05-20', 4000000, true],
            ['Dewi Lestari', 'Tukang Jahit', 'female', 'dewi.lestari@gmail.com', '+6281987654321', 'Palmerah, Jakarta Barat', '2024-06-10', 3500000, true],
            ['Eko Prasetyo', 'Admin Gudang', 'male', 'eko.prasetyo@gmail.com', '+6281123456789', 'Makasar, Jakarta Timur', '2024-07-01', 4000000, true],
            ['Hendra Gunawan', 'Staff Packing', 'male', 'hendra.gunawan@gmail.com', '+6281398765432', 'Ciledug, Tangerang', '2024-09-05', 3000000, true],
            ['Kartika Putri', 'Admin Keuangan', 'female', 'kartika.putri@gmail.com', '+6281912345678', 'Kemang, Jakarta Selatan', '2024-12-01', 5000000, true],
            ['Tono Riyanto', 'Tukang Sablon', 'male', 'tono.riyanto@gmail.com', '+6281298765433', 'Kramat Jati, Jakarta Timur', '2023-10-01', 4000000, false], // Inactive
        ];

        foreach ($employees as [$name, $position, $gender, $email, $phone, $address, $joinDate, $salary, $isActive]) {
            Employee::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'position' => $position,
                    'gender' => $gender,
                    'phone_number' => $phone,
                    'address' => $address,
                    'join_date' => Carbon::parse($joinDate),
                    'salary' => $salary,
                    'is_active' => $isActive,
                    'end_date' => $isActive ? null : Carbon::parse('2026-01-15'),
                ]
            );
        }
    }
}
