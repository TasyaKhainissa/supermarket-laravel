<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $qty = (int) $request->input('qty', 1);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        $newQty = $item ? $item->qty + $qty : $qty;

        // Validasi stok
        if ($newQty > $product->stock) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jumlah melebihi stok yang tersedia. Maksimal stok: ' . $product->stock
                ], 400);
            }
            return redirect()->back()->with('error', 'Jumlah pesanan melebihi stok yang tersedia!');
        }

        if ($item) {
            $item->qty = $newQty;
            $item->save();
        } else {
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'qty'        => $qty,
                'price'      => $product->price,
            ]);
        }

        $cartCount = $cart->items()->sum('qty');

        if ($request->ajax()) {
            session(['cartCount' => $cartCount]);
            return response()->json(['success' => true, 'cartCount' => $cartCount]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function increase(CartItem $item)
    {
        if ($item->cart->user_id === Auth::id()) {
            if ($item->qty < $item->product->stock) {
                $item->qty += 1;
                $item->save();
            } else {
                return redirect()->back()->with('error', 'Jumlah sudah mencapai stok maksimal!');
            }
        }
        return redirect()->back();
    }

    public function decrease(CartItem $item)
    {
        if ($item->cart->user_id === Auth::id()) {
            if ($item->qty > 1) {
                $item->qty -= 1;
                $item->save();
            } else {
                $item->delete();
            }
        }
        return redirect()->back();
    }

    public function remove(CartItem $item)
    {
        if ($item->cart->user_id === Auth::id()) {
            $item->delete();
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }

    public function updateQty(Request $request, CartItem $item)
    {
        if ($item->cart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $qty = (int) $request->input('qty', 1);

        if ($qty < 1) {
            $qty = 1;
        }

        // Validasi stok
        if ($qty > $item->product->stock) {
            return response()->json(['success' => false, 'message' => 'Jumlah melebihi stok yang tersedia']);
        }

        $item->qty = $qty;
        $item->save();

        return response()->json(['success' => true]);
    }
}
