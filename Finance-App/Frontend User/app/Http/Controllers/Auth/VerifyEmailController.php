<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends ProxyController
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('GET', 'verify-email/' . $request->route('id') . '/' . $request->route('hash'));
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return redirect()->route('login')->with('error', $result['message']);
        }
        return redirect()->route('user.dashboard')->with('status', 'Email di.');
    }
}
