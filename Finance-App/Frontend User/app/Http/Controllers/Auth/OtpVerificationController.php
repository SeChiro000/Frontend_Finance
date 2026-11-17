<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OtpVerificationController extends ProxyController
{
    /**
     * Tampilkan halaman input kode OTP.
     */
    public function show(Request $request): RedirectResponse|View
    {
        $userId = $request->session()->get('otp_user_id');
        if (! $userId) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        return view('auth.otp', [
            'kanal' => 'email',
            'tujuanTertutup' => 'email Anda',
        ]);
    }

    /**
     * Konfirmasi kode OTP yang diinput user.
     */
    public function verify(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('otp_user_id');
        if (! $userId) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $validated = $request->validate([
            'kode' => ['required', 'string', 'digits:6'],
        ], [], ['kode' => 'verification code']);

        $result = $this->proxy->request('POST', 'register/verify-otp', [
            'user_id' => $userId,
            'kode' => $validated['kode'],
        ]);

        if (! $result['success']) {
            return back()->withErrors(['kode' => $result['message'] ?? 'Verifikasi gagal.']);
        }

        $data = $result['data'];
        $token = $data['token'] ?? null;
        if ($token) {
            $this->storeToken($token);
        }
        if (isset($data['user'])) {
            session(['user' => $data['user']]);
        }

        $request->session()->forget('otp_user_id');
        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

    /**
     * Kirim ulang kode OTP baru.
     */
    public function resend(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('otp_user_id');
        if (! $userId) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $result = $this->proxy->request('POST', 'register/verify-otp/resend', [
            'user_id' => $userId,
        ]);

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('status', 'Kode OTP baru telah dikirim.');
    }
}
