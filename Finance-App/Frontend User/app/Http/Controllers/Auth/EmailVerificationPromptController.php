<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class EmailVerificationPromptController extends ProxyController
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $result = $this->proxy->request('GET', 'verify-email');
        if ($request->expectsJson()) {
            return response()->json($result['data'] ?? []);
        }
        return view('auth.verify-email', ['data' => $result['data'] ?? []]);
    }
}
