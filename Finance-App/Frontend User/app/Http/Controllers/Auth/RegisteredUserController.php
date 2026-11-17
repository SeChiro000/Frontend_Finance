<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends ProxyController
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     * Meneruskan ke API teman.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['required', 'confirmed'],
        ]);

        $result = $this->proxy->request('POST', 'register', [
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if (! $result['success']) {
            throw ValidationException::withMessages([
                'email' => $result['message'] ?? 'Registrasi gagal.',
            ]);
        }

        // Simpan user_id ke session untuk verifikasi OTP
        $data = $result['data'];
        if (isset($data['user_id'])) {
            session()->put('otp_user_id', $data['user_id']);
        }

        return redirect()->route('otp.show')->with('status', 'Akunregistered. Kode OTP telah dikirim.');
    }

    /**
     * API Endpoint untuk registrasi user via email.
     */
    public function apiStore(Request $request): JsonResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $result = $this->proxy->request('POST', 'register', [
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if (! $result['success']) {
            throw ValidationException::withMessages([
                'email' => $result['message'] ?? 'Registrasi gagal.',
            ]);
        }

        return response()->json($result['data'], 201);
    }

    /**
     * API Endpoint untuk verifikasi kode OTP.
     */
    public function apiVerifyOtp(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => ['required', 'integer'],
            'kode' => ['required', 'string', 'digits:6'],
        ]);

        $result = $this->proxy->request('POST', 'register/verify-otp', [
            'user_id' => $request->user_id,
            'kode' => $request->kode,
        ]);

        if (! $result['success']) {
            throw ValidationException::withMessages([
                'kode' => $result['message'] ?? 'Verifikasi gagal.',
            ]);
        }

        return response()->json($result['data']);
    }
}
