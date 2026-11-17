<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class PasswordController extends ProxyController
{
    public function update(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('PUT', 'password', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['status' => 'password-updated']);
        }
        return back()->with('status', 'password-updated');
    }
}
