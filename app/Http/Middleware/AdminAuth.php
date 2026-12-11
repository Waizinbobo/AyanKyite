<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        \Illuminate\Support\Facades\Log::info('AdminAuth middleware check', [
            'url' => $request->url(),
            'method' => $request->method(),
            'authenticated' => \Illuminate\Support\Facades\Auth::check(),
            'user' => \Illuminate\Support\Facades\Auth::user() ? [
                'id' => \Illuminate\Support\Facades\Auth::user()->id,
                'email' => \Illuminate\Support\Facades\Auth::user()->email,
                'role' => \Illuminate\Support\Facades\Auth::user()->role
            ] : null,
            'session_id' => $request->session()->getId()
        ]);

        if (!Auth::check()) {
            \Illuminate\Support\Facades\Log::warning('AdminAuth: User not authenticated');
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login to continue.',
                    'redirect' => '/admin/login'
                ], 401);
            }

            return redirect('/admin/login');
        }

        // Check if user has admin role
        if (Auth::user()->role !== 'admin') {
            \Illuminate\Support\Facades\Log::warning('AdminAuth: User is not admin', [
                'user_role' => Auth::user()->role
            ]);
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Access denied. Admin privileges required.',
                    'redirect' => '/admin/login'
                ], 403);
            }

            return redirect('/admin/login');
        }

        \Illuminate\Support\Facades\Log::info('AdminAuth: Access granted');
        return $next($request);
    }
}
