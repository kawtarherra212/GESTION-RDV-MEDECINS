<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Check if user has any of the allowed roles
        if (!in_array($request->user()->role, $roles)) {
            // Redirect based on user's actual role
            return $this->redirectBasedOnRole($request->user()->role);
        }

        return $next($request);
    }

    private function redirectBasedOnRole($role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'doctor':
                return redirect()->route('doctor.dashboard');
            case 'patient':
                return redirect()->route('dashboard');
            default:
                return redirect()->route('home');
        }
    }
}