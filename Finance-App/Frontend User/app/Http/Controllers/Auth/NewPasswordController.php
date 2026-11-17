<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NewPasswordController extends ProxyController
{
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['token' => $request->route('token')]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('POST', 'reset-password', $request->all());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        return redirect()->route('login')->with('status', 'Password di.');
    }
}
