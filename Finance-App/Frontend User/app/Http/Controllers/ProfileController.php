<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends ProxyController
{
    public function frontendEdit(Request $request): View|JsonResponse
    {
        $result = $this->proxy->request('GET', 'account', [], $this->token());
        $data = $result['success'] ? ($result['data'] ?? []) : [];
        $userData = $data['user'] ?? ($result['success'] ? $data : []);

        if (! is_array($userData)) {
            $userData = (array) $userData;
        }

        $userData = array_merge([
            'nama' => 'User',
            'email' => '',
            'nomor_telepon' => '',
            'lokasi' => '',
            'mata_uang' => 'IDR',
            'avatar_path' => null,
        ], $userData);

        if ($request->expectsJson()) {
            return response()->json([
                'user' => $userData,
                'avatar_url' => isset($userData['avatar_path']) && $userData['avatar_path'] ? asset('storage/'.$userData['avatar_path']) : null,
            ]);
        }
        return $this->view('account', [
            'user' => $userData,
            'avatarUrl' => isset($userData['avatar_path']) && $userData['avatar_path'] ? asset('storage/'.$userData['avatar_path']) : null,
        ]);
    }

    public function frontendUpdate(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('PATCH', 'account', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['status' => 'profile-updated']);
        }
        return redirect()->route('account')->with('status', 'profile-updated');
    }

    public function switchCurrency(Request $request): JsonResponse
    {
        $result = $this->proxy->request('PATCH', 'account/currency', $request->all(), $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }

        $userSession = session('user', []);
        if (is_array($userSession)) {
            $userSession['mata_uang'] = $request->input('mata_uang');
            session(['user' => $userSession]);
        }

        return response()->json($result['data']);
    }

    public function updateAvatar(Request $request): JsonResponse
    {
        $result = $this->proxy->request('POST', 'account/avatar', $request->all(), $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json($result['data']);
    }

    public function deleteAvatar(Request $request): JsonResponse
    {
        $result = $this->proxy->request('DELETE', 'account/avatar', [], $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json([], 204);
    }
}
