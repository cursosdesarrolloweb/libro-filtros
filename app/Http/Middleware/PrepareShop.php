<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Inicia sesión con el cliente de SHOP_USER. */
class PrepareShop
{
    public function handle(Request $request, Closure $next): Response
    {
        Auth::onceUsingId(config('shop.user'));

        return $next($request);
    }
}
