<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user(); // ✅ ambil user dari guard

                if ($user && $user->role === 'admin') {
                    return redirect()->route('products.index'); // admin → ke halaman admin
                }

                return redirect()->route('catalog.index'); // customer → ke catalog
            }
        }

        return $next($request);
    }
}
