<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index()
    {
        $orders = Order::with('user','items.product')->latest()->get();
        return view('admin.transactions.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product','user', 'address');

        // Hitung subtotal produk
        $subtotal = $order->items->sum(fn($item) => $item->qty * $item->price);

        // Pajak 10%
        $pajak = $subtotal * 0.1;

        // Total awal sebelum diskon
        $totalAwal = $subtotal + $pajak;

        return view('admin.transactions.show', compact('order', 'subtotal', 'pajak', 'totalAwal'));
    }

       public function pdf($id)
    {
        $order = Order::with(['items.product', 'user', 'address'])->findOrFail($id);

        $subtotal = $order->items->sum(fn($item) => $item->price * $item->qty);
        $pajak = $subtotal * 0.10; // 10%
        $totalAwal = $subtotal + $pajak;
        $discount = $order->discount ?? 0;
        $total = $order->total;

        $data = compact('order', 'subtotal', 'pajak', 'totalAwal', 'discount','total');

        // Set opsi tambahan jika diperlukan
        $pdf = Pdf::loadView('admin.transactions.pdf', $data)
                ->setOptions([
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'sans-serif'
                  ]);

        // Bisa stream atau download
        return $pdf->stream("Struk_Order_{$order->id}.pdf");
    }
}
