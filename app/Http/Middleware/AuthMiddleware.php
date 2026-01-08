<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {  if ($request->is('/') || $request->is('login') || $request->is('register')) {
            return $next($request);
        }

        // // Require login for protected routes
        // if (!Auth::check()) {
        //     return redirect()->route('home'); // send to login/register page
        // }

        // $user = Auth::user();
        // if ($user->role !== 'a') {
        //     return redirect()->route('measurements.index');
        // }

        return $next($request);
    }
}
