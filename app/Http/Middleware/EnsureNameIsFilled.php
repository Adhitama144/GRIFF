<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureNameIsFilled
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sedang login
        if (Auth::check()) {

            // 2. Ambil user saat ini
            $user = Auth::user();

            // 3. Cek apakah 'name' null dan pastikan user tidak sedang berada di halaman verification
            // (Agar tidak terjadi infinite loop redirect)
            if (is_null($user->name) && !$request->routeIs('verify')) {
                return redirect()->route('verify');
            }
        }

        return $next($request);
    }
}
