<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;

class DashboardAdminController extends Controller
{
   public function index()
    {
        // Statistik utama
        $totalPendapatan = Order::where('status', 'paid')->sum('total');
        $totalKategori = Category::count();
        $totalSupplier = Supplier::count();
        $totalProduk = Product::count();
        $totalStock = Product::sum('stock');
        $totalTransaksi = Order::count();

        // Pesanan terbaru (5 order terakhir)
        $pesananTerbaru = Order::with('user')->latest()->take(5)->get();

        $batasStokMenipis = 10;
        $stokMenipis = Product::where('stock', '<=', $batasStokMenipis)->get();


            // === Grafik penjualan bulanan ===
        $penjualanBulanan = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan, SUM(total) as total")
            ->where('status', 'paid')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $labels = $penjualanBulanan->keys();
        $data = $penjualanBulanan->values();

        return view('admin.dashboard', compact(
            'totalPendapatan',
            'totalKategori',
            'totalSupplier',
            'totalProduk',
            'totalStock',
            'totalTransaksi',
            'pesananTerbaru',
            'stokMenipis',
            'labels',
            'data'
        ));
    }
}
