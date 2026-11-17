<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EmailVerificationNotificationController extends ProxyController
{
    public function store(Request $request): JsonResponse
    {
        $result = $this->proxy->request('POST', 'email/verification-notification', [], $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json(['status' => 'verification-link-sent']);
    }
}
