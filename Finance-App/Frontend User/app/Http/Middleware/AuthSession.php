<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthSession
{
    public function handle(Request $request, Closure $next)
    {
        $userData = session('user');
        if (! $userData) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        if (! Auth::check() && is_array($userData)) {
            $user = new User();
            $user->forceFill($userData);
            $user->exists = true;
            Auth::setUser($user);
        }

        return $next($request);
    }
}
