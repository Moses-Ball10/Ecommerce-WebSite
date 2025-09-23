<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // If the user is admin
                if (Auth::user()->isAdmin) {
                    return redirect()->route('admin_home_page');
                }

                // If normal user
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}
