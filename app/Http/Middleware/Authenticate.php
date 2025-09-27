<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Redirect ke login kalau belum autentikasi (untuk request web/non-JSON).
     */
    protected function redirectTo($request): ?string
    {
        if (! $request->expectsJson()) {
            return route('login'); // otomatis arahkan ke halaman login
        }
        return null;
    }
}
