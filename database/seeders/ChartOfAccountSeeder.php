<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;

class ChartOfAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // code, name, type, normal_balance
            ['1101', 'Kas', 'asset', 'debit'],
            ['1102', 'Bank', 'asset', 'debit'],
            ['1201', 'Piutang Usaha', 'asset', 'debit'],
            ['1301', 'Persediaan Bahan Baku', 'asset', 'debit'],
            ['1302', 'Persediaan Barang Jadi', 'asset', 'debit'],
            ['1501', 'PPN Masukan', 'asset', 'debit'],
            ['2101', 'Hutang Usaha', 'liability', 'credit'],
            ['3101', 'Modal Pemilik', 'equity', 'credit'],
            ['4101', 'Penjualan', 'revenue', 'credit'],
            ['4102', 'Diskon Penjualan', 'revenue', 'debit'],
            ['4201', 'Pendapatan Ongkir', 'revenue', 'credit'],
            ['5101', 'Harga Pokok Penjualan', 'cogs', 'debit'],
            ['5201', 'Biaya Angkut Pembelian', 'cogs', 'debit'],
            ['5202', 'Potongan Pembelian', 'cogs', 'credit'],
            ['6101', 'Beban Gaji', 'expense', 'debit'],
            ['6102', 'Beban Listrik & Air', 'expense', 'debit'],
            ['6103', 'Beban Sewa', 'expense', 'debit'],
            ['6104', 'Beban Upah Produksi', 'expense', 'debit'],
            ['6199', 'Beban Lain-lain', 'expense', 'debit'],
        ];

        foreach ($accounts as [$code, $name, $type, $normal]) {
            ChartOfAccount::firstOrCreate(
                ['code' => $code],
                ['name' => $name, 'type' => $type, 'normal_balance' => $normal, 'is_postable' => true, 'is_active' => true],
            );
        }
    }
}
