<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ProxyController;
use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotifikasiController extends ProxyController
{
    public function frontendIndex(Request $request): View|JsonResponse
    {
        $params = [];
        if ($request->filled('read')) {
            $params['read'] = $request->boolean('read');
        }
        $result = $this->proxy->request('GET', 'notifications', $params, $this->token());
        $notificationsData = $result['success'] ? ($result['data'] ?? []) : [];
        $notificationsList = isset($notificationsData['data']) && is_array($notificationsData['data']) ? $notificationsData['data'] : (is_array($notificationsData) ? $notificationsData : []);
        $notifications = collect($notificationsList);

        if ($request->expectsJson()) {
            return response()->json($notifications);
        }
        return $this->view('notifications', [
            'notifications' => $notifications,
            'readIds' => $notifications->where('read', true)->pluck('id')->values(),
        ]);
    }

    public function index(Request $request): View
    {
        $result = $this->proxy->request('GET', 'notifikasi', [], $this->token());
        $notifikasiData = $result['success'] ? ($result['data'] ?? []) : [];
        $notifikasiList = isset($notifikasiData['data']) && is_array($notifikasiData['data']) ? $notifikasiData['data'] : (is_array($notifikasiData) ? $notifikasiData : []);

        return $this->view('notifikasi.index', ['notifikasi' => collect($notifikasiList)]);
    }

    public function read(string $notifikasi): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $result = $this->proxy->request('PATCH', 'notifications/' . $notifikasi . '/read', [], $this->token());
        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json(['success' => $result['success']], $result['status']);
        }
        return back();
    }

    public function readAll(): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $result = $this->proxy->request('PATCH', 'notifications/read-all', [], $this->token());
        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json(['success' => $result['success']], $result['status']);
        }
        return back();
    }
}
