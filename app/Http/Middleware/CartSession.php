<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CartSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $sessionId = $request->session()->getId();
        
        if (auth()->check()) {
            $cart = \App\Models\Cart::firstOrCreate(['user_id' => auth()->id()]);
        } else {
            $cart = \App\Models\Cart::firstOrCreate(['session_id' => $sessionId]);
        }

        $request->merge(['cart' => $cart]);
        
        return $next($request);
    }
}
