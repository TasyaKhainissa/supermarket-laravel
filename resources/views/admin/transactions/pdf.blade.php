<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan #{{ $order->id }}</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            margin: 0;
            padding: 0;
            color: #000;
        }
        .struk {
            width: 240pt; /* sekitar 80mm */
            margin: 0 auto;
            padding: 10pt;
        }
        .header, .footer {
            text-align: center;
        }
        .header h2, .header h4 {
            margin: 0;
            padding: 2pt 0;
        }
        .info, .alamat {
            margin: 6pt 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }
        table th, table td {
            padding: 2pt 1pt;
            border-bottom: 1px dashed #ccc;
            text-align: left;
        }
        .text-end {
            text-align: right;
        }
        .total {
            font-weight: bold;
            font-size: 10pt;
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="header">
            <h2>EazyMart</h2>
            <p>Jl. Raya Bekasi No.123<br>Telp: 0812-3456-7890</p>
            <hr>
            <h4>Struk Pesanan</h4>
        </div>

        <div class="info">
            <p><strong>No Pesanan:</strong> #{{ $order->id }}</p>
            <p><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Pembayaran:</strong> 
                @php
                    $methods = [
                        'cash' => 'Cash (Tunai di Kasir)',
                        'qris' => 'QRIS',
                        'bca' => 'Transfer BCA',
                        'bri' => 'Transfer BRI',
                        'bni' => 'Transfer BNI',
                        'mandiri' => 'Transfer Mandiri',
                    ];
                @endphp
                {{ $methods[$order->payment_method] ?? ucfirst($order->payment_method) }}
            </p>
        </div>

        @if($order->address)
        <div class="alamat">
            <p><strong>Alamat Pengiriman:</strong></p>
            <p>{{ $order->address->recipient_name }} ({{ $order->address->phone }})</p>
            <p>{{ $order->address->address }}</p>
            <p>{{ $order->address->city }}, {{ $order->address->province }} - {{ $order->address->postal_code }}</p>
        </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->qty }}</td>
                    <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end">Subtotal</td>
                    <td class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">Pajak (10%)</td>
                    <td class="text-end">Rp {{ number_format($pajak, 0, ',', '.') }}</td>
                </tr>
                @if(!empty($discount) && $discount > 0)
                <tr>
                    <td colspan="3" class="text-end">Diskon</td>
                    <td class="text-end">- Rp {{ number_format($discount, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr>
                    <td colspan="3" class="text-end total">Total</td>
                    <td class="text-end total">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <p>Terima kasih telah berbelanja</p>
            <p>Barang yang dibeli tidak dapat dikembalikan</p>
        </div>
    </div>
</body>
</html>
