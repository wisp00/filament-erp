<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable =['key', 'value'];

    public const INVOICE_DEFAULTS = [
        'company_name' => 'PT.KODAI BAJU',
        'company_address' => 'Jl. Koto Panjang',
        'company_city' => 'Jakarta Barat, DKI Jakarta',
        'company_phone' => null,
        'company_email' => 'kodai.baju@gmail.com',
        'invoice_logo' => null,
        'invoice_title' => 'Invoice',
        'invoice_accent' => '#1f2937',

    ];
}