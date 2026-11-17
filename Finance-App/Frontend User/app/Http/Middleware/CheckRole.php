<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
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

        if (($userData['role'] ?? 'user') !== $role) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
