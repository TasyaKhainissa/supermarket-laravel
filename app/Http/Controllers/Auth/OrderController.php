<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf; 
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $order->load(['items.product', 'address']);

        // Subtotal (harga semua produk)
        $subtotal = $order->items->sum(fn($item) => $item->qty * $item->price);

        // Pajak 10%
        $pajak = $subtotal * 0.1;

        // Total sebelum diskon
        $totalAwal = $subtotal + $pajak;

        return view('orders.show', compact('order', 'subtotal', 'pajak', 'totalAwal'));
    }

    public function print($id)
    {
        $order = \App\Models\Order::with(['items.product', 'address'])->findOrFail($id);
        
        // bisa pakai view khusus untuk print
        return view('orders.print', [
            'order' => $order,
            'subtotal' => $order->items->sum(fn($i) => $i->qty * $i->price),
            'pajak' => $order->items->sum(fn($i) => $i->qty * $i->price) * 0.1,
        ]);
    }

    public function download($id)
    {
        $order = Order::with(['items.product', 'address'])->findOrFail($id);

        $subtotal = $order->items->sum(fn($item) => $item->price * $item->qty);
        $pajak = $subtotal * 0.10;
        $totalAwal = $subtotal + $pajak;

        $pdf = Pdf::loadView('orders.print', compact('order', 'subtotal', 'pajak', 'totalAwal'))
            ->setPaper([0, 0, 260, 500], 'portrait');

        return $pdf->download("struk-order-{$order->id}.pdf");
    }



}
