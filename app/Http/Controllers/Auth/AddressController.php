<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Auth::user()->addresses;
        return view('admin.addresses.index', compact('addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|digits_between:12,15', // hanya angka, min 12, max 15
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|digits_between:4,6', // hanya angka, min 6, max 10
        ]);


        Address::create([
            'user_id' => Auth::id(),
            'recipient_name' => $request->recipient_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'province' => $request->province,
            'postal_code' => $request->postal_code,
            'is_default' => false,
        ]);

        return redirect()->back()->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function setDefault(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        // Reset default alamat lain
        Address::where('user_id', Auth::id())->update(['is_default' => false]);

        $address->is_default = true;
        $address->save();

        return redirect()->back()->with('success', 'Alamat default berhasil diubah.');
    }

    public function destroy(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();
        return redirect()->back()->with('success', 'Alamat berhasil dihapus.');
    }
}
