<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleAuthController extends ProxyController
{
    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $mode = $request->query('mode', 'login');
        $callbackUrl = route('auth.google.callback');
        $friendGoogleUrl = "https://sinuous-fame-jazz.ngrok-free.dev/auth/google?mode={$mode}&redirect_uri=" . urlencode($callbackUrl);
        return redirect()->away($friendGoogleUrl);
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $token = $request->input('token') ?? $request->query('token');
        if ($token) {
            session(['api_token' => $token]);
        }

        $result = $this->proxy->request('GET', 'account', [], $this->token());
        if ($result['success']) {
            $data = $result['data'] ?? [];
            $userData = $data['user'] ?? $data;
            if ($userData) {
                session(['user' => $userData]);
                if (is_array($userData)) {
                    $user = new \App\Models\User();
                    $user->forceFill($userData);
                    $user->exists = true;
                    \Illuminate\Support\Facades\Auth::login($user);
                }
            }
        }

        return redirect()->route('dashboard')->with('status', 'Berhasil login dengan Google!');
    }
}
