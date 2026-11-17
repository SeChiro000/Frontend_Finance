<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends ProxyController
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $result = $this->proxy->request('POST', 'login', [
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        if (! $result['success']) {
            $message = $result['message'] ?? 'Login gagal.';
            throw ValidationException::withMessages(['email' => $message]);
        }

        $data = $result['data'];
        $token = $data['token'] ?? null;

        if (! $token) {
            throw ValidationException::withMessages([
                'email' => 'Token tidak diterima dari server teman.',
            ]);
        }

        $this->storeToken($token);

        $userData = $data['user'] ?? null;
        if ($userData) {
            session([
                'user' => $userData,
                'login_remember' => $request->boolean('remember'),
            ]);
        }

        $request->session()->regenerate();

        $role = $userData['role'] ?? 'user';

        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->to('/dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $token = $this->token();
        if ($token) {
            $this->proxy->request('POST', 'logout', [], $token);
        }

        $this->forgetToken();
        session()->forget('user');

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Logout sudah.');
    }
}
