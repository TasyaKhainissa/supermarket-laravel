<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        Paginator::useBootstrap();

           View::composer('layouts.navbar', function ($view) {
            if (Auth::check()) {
                $cart = Cart::with('items')
                    ->where('user_id', Auth::id())
                    ->first();

                $cartCount = $cart ? $cart->items->sum('qty') : 0;

                $view->with('cartCount', $cartCount);
            } else {
                $view->with('cartCount', 0);
            }
        });

    }
}
