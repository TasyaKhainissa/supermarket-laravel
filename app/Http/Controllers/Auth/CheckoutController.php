<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $addresses = Address::where('user_id', Auth::id())->get();


        session()->forget(['checkout_coupon_id', 'checkout_discount','checkout_coupon_code']);

        return view('checkout.index', compact('cart', 'addresses'));
    }

    public function applyCoupon(Request $request)
{
    $request->validate([
        'coupon_code' => 'required|string',
    ]);

    $coupon = Coupon::whereRaw('BINARY `code` = ?', [$request->coupon_code])
        ->where('is_active', true)
        ->where(function ($q) {
            $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
        })
        ->where(function ($q) {
            $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
        })
        ->first();

    if (!$coupon) {
        return response()->json([
            'success' => false,
            'message' => 'Kode kupon tidak valid atau sudah kadaluarsa.',
        ]);
    }

    // cek batas penggunaan
    if (!is_null($coupon->max_usage) && $coupon->used >= $coupon->max_usage) {
        return response()->json([
            'success' => false,
            'message' => 'Kupon sudah mencapai batas penggunaan.',
        ]);
    }

    $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
    $total = $cart->items->sum(fn($item) => $item->qty * $item->product->price);
    $pajak = $total * 0.1;

    // cek minimum order
    if ($total < $coupon->min_order) {
        return response()->json([
            'success' => false,
            'message' => 'Minimal belanja Rp ' . number_format($coupon->min_order, 0, ',', '.') . ' untuk menggunakan kupon ini.',
        ]);
    }

    // hitung diskon
    if ($coupon->type === 'percent') {
        $discount = ($total * $coupon->value) / 100;
    } else {
        $discount = $coupon->value;
    }
    $discount = min($discount, $total);

    $grandTotal = max(0, $total + $pajak - $discount);

    // simpan di session
    session([
        'checkout_coupon_id'   => $coupon->id,
        'checkout_discount'    => $discount,
    ]);

    return response()->json([
        'success' => true,
        'discount' => $discount,
        'grand_total' => $grandTotal,
        'message' => 'Kupon berhasil diterapkan!',
    ]);
}




    public function store(Request $request)
{
    $request->validate([
        'payment_method' => 'required|string|in:bca,bri,bni,mandiri,qris',
        'address_id' => 'required|exists:addresses,id',
    ]);

    $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

    if (!$cart || $cart->items->count() === 0) {
        return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
    }

    $total = $cart->items->sum(fn($item) => $item->qty * $item->product->price);
    $pajak = $total * 0.1;

    $discount = session('checkout_discount', 0);
    $couponId = session('checkout_coupon_id', null);

    // Validasi ulang kupon sebelum dipakai
    if ($couponId) {
        $coupon = Coupon::find($couponId);

        if (
            !$coupon ||
            !$coupon->is_active ||
            ($coupon->valid_from && $coupon->valid_from > now()) ||
            ($coupon->valid_until && $coupon->valid_until < now()) ||
            $total < $coupon->min_order ||
            (!is_null($coupon->max_usage) && $coupon->used >= $coupon->max_usage)
        ) {
            // kupon tidak valid → hapus session
            session()->forget(['checkout_discount', 'checkout_coupon_id']);
            $discount = 0;
            $couponId = null;
    
            return redirect()->route('checkout.index')->with('warning', 'Kupon tidak valid, telah dihapus.');
        }
    }

    $grandTotal = max(0, $total + $pajak - $discount);

    DB::transaction(function () use ($cart, $request, $grandTotal, $discount, $couponId) {
        $order = Order::create([
            'user_id' => Auth::id(),
            'address_id' => $request->address_id,
            'total' => $grandTotal,
            'payment_method' => $request->payment_method,
            'status' => 'paid',
            'coupon_id' => $couponId,
            'discount' => $discount,
        ]);

        foreach ($cart->items as $item) {
            $product = $item->product;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'qty' => $item->qty,
                'price' => $product->price,
            ]);

            $product->decrement('stock', $item->qty);
        }

        $cart->items()->delete();

        if ($couponId) {
            Coupon::where('id', $couponId)->increment('used');
        }
    });

    // bersihkan session kupon
    session()->forget(['checkout_discount', 'checkout_coupon_id']);

    return view('checkout.success');
}

}
