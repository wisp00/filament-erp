<?php

use App\Models\Sale;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::get('/sales/{sale}/invoice', function (Sale $sale) {
    // Eager load the relationships to prevent N+1 query issues
    $sale->load(['customer', 'items.productVariant.product', 'payments']);
    
    return view('invoices.sale', compact('sale'));
})->name('sales.invoice')->middleware('auth');