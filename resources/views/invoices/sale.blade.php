<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $sale->sku }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .print-border { border: 1px solid #e5e7eb !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-8 text-gray-800 font-sans">

    <!-- Print Button (Hidden when actually printing) -->
    <div class="max-w-4xl mx-auto mb-4 no-print text-right">
        <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 font-semibold">
            🖨️ Print / Save as PDF
        </button>
    </div>

    <!-- A4 Paper Container -->
    <div class="max-w-4xl mx-auto bg-white p-10 shadow-lg rounded-sm print-border">
        
        <!-- Header -->
        <div class="flex justify-between items-start border-b-2 border-gray-200 pb-6 mb-6">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 tracking-wider">INVOICE</h1>
                <p class="text-sm text-gray-500 mt-1"># {{ $sale->sku }}</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold text-gray-800">PT Kodai Baju Kick Andy</h2>
                <p class="text-sm text-gray-600">Jl. Polak Gudang City]</p>
                <p class="text-sm text-gray-600">Sumatera Barat, Indonesia</p>
                <p class="text-sm text-gray-600">KBKA@apparel.com</p>
            </div>
        </div>

        <!-- Billing Info -->
        <div class="flex justify-between mb-8">
            <div>
                <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider mb-2">Tagihan Kepada:</h3>
                <p class="font-bold text-gray-800">{{ $sale->customer->name }}</p>
                <p class="text-sm text-gray-600">{{ $sale->customer->address ?? '-' }}</p>
                <p class="text-sm text-gray-600">{{ $sale->customer->phone_number ?? '-' }}</p>
            </div>
            <div class="text-right">
                <p><span class="text-gray-500 font-semibold">Tanggal Order:</span> {{ $sale->order_date->format('d M Y') }}</p>
                <p><span class="text-gray-500 font-semibold">Jatuh Tempo:</span> {{ $sale->delivery_date->format('d M Y') }}</p>
                <p><span class="text-gray-500 font-semibold">Status:</span> 
                    <span class="uppercase {{ $sale->payment_status === 'paid' ? 'text-green-600' : 'text-red-600' }} font-bold">
                        {{ $sale->payment_status }}
                    </span>
                </p>
            </div>
        </div>

        <!-- Items Table -->
        <table class="w-full text-left mb-8 border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-600 text-sm uppercase tracking-wider">
                    <th class="p-3 border-b">Deskripsi Barang</th>
                    <th class="p-3 border-b text-center">Qty</th>
                    <th class="p-3 border-b text-right">Harga Satuan</th>
                    <th class="p-3 border-b text-right">Diskon</th>
                    <th class="p-3 border-b text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($sale->items as $item)
                <tr class="border-b">
                    <td class="p-3">
                        <p class="font-semibold text-gray-800">{{ $item->productVariant->product->name }}</p>
                        <p class="text-xs text-gray-500">Var: {{ strtoupper($item->productVariant->size) }} / {{ $item->productVariant->color }}</p>
                    </td>
                    <td class="p-3 text-center">{{ $item->quantity }}</td>
                    <td class="p-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="p-3 text-right">Rp {{ number_format($item->discount, 0, ',', '.') }}</td>
                    <td class="p-3 text-right font-semibold">Rp {{ number_format($item->line_total, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="flex justify-end mb-8">
            <div class="w-1/2">
                <div class="flex justify-between py-1">
                    <span class="text-gray-600">Subtotal Barang:</span>
                    <span class="font-semibold">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-gray-600">Diskon Transaksi:</span>
                    <span class="text-red-600 font-semibold">- Rp {{ number_format($sale->discount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-gray-600">Biaya Pengiriman:</span>
                    <span class="font-semibold">Rp {{ number_format($sale->shipping_fee, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-2 border-t-2 border-gray-800 mt-2">
                    <span class="text-lg font-bold text-gray-800">TOTAL GRAND:</span>
                    <span class="text-lg font-bold text-gray-800">Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-1 text-sm">
                    <span class="text-gray-600">Sudah Dibayar:</span>
                    <span class="text-green-600 font-semibold">Rp {{ number_format($sale->amount_paid, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-1 text-sm bg-gray-100 p-2 mt-1 rounded">
                    <span class="text-gray-800 font-bold">SISA TAGIHAN:</span>
                    <span class="text-red-600 font-bold">Rp {{ number_format($sale->total - $sale->amount_paid, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="border-t border-gray-200 pt-4 text-sm text-gray-500 text-center">
            <p>Terima kasih atas pesanan Anda.</p>
            <p>Pembayaran dapat ditransfer ke: <strong>BCA 8830123456 a.n PT Nusantara Apparel</strong></p>
        </div>
    </div>

</body>
</html>