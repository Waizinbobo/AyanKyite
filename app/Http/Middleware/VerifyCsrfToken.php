<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'admin/*', // Exclude admin routes from CSRF protection
        'api/admin/*', // Exclude API admin routes from CSRF protection
        'api/orders', // Exclude orders API from CSRF protection
        'api/orders/*', // Exclude orders API with parameters from CSRF protection
        'api/*', // Exclude all API routes from CSRF protection
        'register-user', // Exclude user registration
        'check-user-login', // Exclude user login check
        'update-user-profile/*', // Exclude user profile updates
        'change-user-password/*', // Exclude password changes
        'api/reservations', // Exclude reservation API
        'api/reservations/*', // Exclude reservation API with parameters
    ];
}
