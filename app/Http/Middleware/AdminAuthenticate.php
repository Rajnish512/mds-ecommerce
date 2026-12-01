<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Lets through only signed-in users with the admin role (role = 2). */
class AdminAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('admin')->user();

        if (! $user) {
            return redirect()->guest(route('admin.login'));
        }

        if ((int) $user->role !== 2) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with('error', 'You are not authorised to access the admin panel.');
        }

        return $next($request);
    }
}
