<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConfirmablePasswordController extends ProxyController
{
    public function show(Request $request): View
    {
        return view('auth.confirm-password');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('POST', 'confirm-password', $request->only('password'), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        return back()->with('status', 'password-confirmed');
    }
}
