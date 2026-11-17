<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends ProxyController
{
    public function index(): View
    {
        $result = $this->proxy->request('GET', 'admin/dashboard');
        $data = $result['success'] ? ($result['data'] ?? []) : [];
        return view('admin.dashboard', [
            'summary' => $data['summary'] ?? [],
            'users' => $data['users'] ?? [],
            'days' => $data['days'] ?? [],
            'chart' => $data['chart'] ?? [],
        ]);
    }

    public function manageUsers(): View
    {
        $result = $this->proxy->request('GET', 'admin/users');
        return view('admin.users', ['users' => $result['data'] ?? []]);
    }

    public function verifyUsers(): View
    {
        $result = $this->proxy->request('GET', 'admin/verify-users');
        return view('admin.verify-users', ['users' => $result['data'] ?? []]);
    }

    public function apiDashboard(): JsonResponse
    {
        $result = $this->proxy->request('GET', 'admin/dashboard');
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json($result['data']);
    }

    public function apiUsers(Request $request): JsonResponse
    {
        $params = [];
        if ($request->filled('q')) $params['q'] = $request->input('q');
        $result = $this->proxy->request('GET', 'admin/users', $params);
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json($result['data']);
    }

    public function apiVerifyUsers(Request $request): JsonResponse
    {
        $params = [];
        if ($request->filled('q')) $params['q'] = $request->input('q');
        $result = $this->proxy->request('GET', 'admin/verify-users', $params);
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json($result['data']);
    }

    public function toggleStatus(Request $request, string $user): JsonResponse|RedirectResponse
    {
        $result = $this->proxy->request('PATCH', 'admin/users/' . $user . '/status', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json($result['data']);
        }
        return back()->with('status', 'Status di.');
    }

    public function banUser(Request $request, string $user): JsonResponse|RedirectResponse
    {
        $result = $this->proxy->request('PATCH', 'admin/users/' . $user . '/ban', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json($result['data']);
        }
        return back()->with('status', 'Akun di.');
    }

    public function verifyUser(Request $request, string $user): JsonResponse|RedirectResponse
    {
        $result = $this->proxy->request('PATCH', 'admin/users/' . $user . '/verify', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json($result['data']);
        }
        return back()->with('status', 'Akun di.');
    }

    public function updateUser(Request $request, string $user): JsonResponse
    {
        $result = $this->proxy->request('PUT', 'admin/users/' . $user, $request->all(), $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json($result['data']);
    }

    public function deleteUser(Request $request, string $user): JsonResponse|RedirectResponse
    {
        $result = $this->proxy->request('DELETE', 'admin/users/' . $user, [], $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json([], 204);
        }
        return back()->with('status', 'User di.');
    }
}
