<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\PaymentAccount;
use Illuminate\Database\Seeder;

class PaymentAccountSeeder extends Seeder
{
    public function run(): void
    {
        $kasAccount = ChartOfAccount::where('code', '1101')->first();
        $bankAccount = ChartOfAccount::where('code', '1102')->first();

        $accounts = [
            [
                'chart_of_account_id' => $bankAccount->id ?? null,
                'name' => 'Bank BCA Operasional',
                'type' => 'bank',
                'account_number' => '8830123456',
                'account_holder' => 'PT Nusantara Apparel',
                'current_balance' => 0.00,
                'is_active' => true,
            ],
            [
                'chart_of_account_id' => $bankAccount->id ?? null,
                'name' => 'Bank Mandiri Bisnis',
                'type' => 'bank',
                'account_number' => '1370012345678',
                'account_holder' => 'PT Nusantara Apparel',
                'current_balance' => 0.00,
                'is_active' => true,
            ],
            [
                'chart_of_account_id' => $kasAccount->id ?? null,
                'name' => 'Kas Utama / Cash Drawer',
                'type' => 'cash',
                'account_number' => null,
                'account_holder' => null,
                'current_balance' => 0.00,
                'is_active' => true,
            ],
            [
                'chart_of_account_id' => $kasAccount->id ?? null,
                'name' => 'Kas Kecil (Petty Cash)',
                'type' => 'cash',
                'account_number' => null,
                'account_holder' => null,
                'current_balance' => 0.00,
                'is_active' => true,
            ],
            [
                'chart_of_account_id' => $bankAccount->id ?? null,
                'name' => 'QRIS & E-Wallet Usaha',
                'type' => 'ewallet', // matches the schema option in your SaleForm
                'account_number' => '08112345678',
                'account_holder' => 'PT Nusantara Apparel',
                'current_balance' => 0.00,
                'is_active' => true,
            ],
        ];

        foreach ($accounts as $account) {
            PaymentAccount::firstOrCreate(
                ['name' => $account['name']], 
                $account
            );
        }
    }
}