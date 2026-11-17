<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DompetController extends ProxyController
{
    public function index(Request $request): View|JsonResponse
    {
        $result = $this->proxy->request('GET', 'dompet', [], $this->token());
        $dompetData = $result['success'] ? ($result['data'] ?? []) : [];

        $dompetList = [];
        if (isset($dompetData['data']) && is_array($dompetData['data'])) {
            $dompetList = $dompetData['data'];
        } elseif (is_array($dompetData)) {
            $dompetList = $dompetData;
        }

        $dompet = collect($dompetList);

        if ($request->expectsJson()) {
            return response()->json($dompet);
        }
        return $this->view('dompet.index', ['dompet' => $dompet]);
    }

    public function create(): View
    {
        return $this->view('dompet.create');
    }

    public function frontendShow(Request $request, string $dompet): View|JsonResponse
    {
        $result = $this->proxy->request('GET', 'dompet/' . $dompet, [], $this->token());
        $data = $result['success'] ? ($result['data'] ?? []) : [];

        if ($request->expectsJson()) {
            return response()->json($data);
        }
        return $this->view('dompet.history', [
            'dompet' => $data['dompet'] ?? null,
            'transactions' => $data['transactions'] ?? [],
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('POST', 'dompet', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Wallet created.'], 201);
        }
        return redirect()->route('dompet.index');
    }

    public function show(string $dompet): View
    {
        $result = $this->proxy->request('GET', 'dompet/' . $dompet, [], $this->token());
        return $this->view('dompet.show', ['dompet' => $result['data'] ?? null]);
    }

    public function edit(string $dompet): View
    {
        $result = $this->proxy->request('GET', 'dompet/' . $dompet, [], $this->token());
        return $this->view('dompet.edit', ['dompet' => $result['data'] ?? null]);
    }

    public function update(Request $request, string $dompet): RedirectResponse
    {
        $result = $this->proxy->request('PUT', 'dompet/' . $dompet, $request->all(), $this->token());
        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }
        return redirect()->route('dompet.index');
    }

    public function frontendUpdate(Request $request, string $dompet): JsonResponse
    {
        $result = $this->proxy->request('PATCH', 'dompet/' . $dompet, $request->all(), $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json(['status' => 'wallet-updated']);
    }

    public function toggleTransfer(Request $request, string $dompet): JsonResponse
    {
        $result = $this->proxy->request('PATCH', 'dompet/' . $dompet . '/toggle-transfer', [], $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json($result['data']);
    }

    public function destroy(Request $request, string $dompet): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('DELETE', 'dompet/' . $dompet, [], $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return redirect()->back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['status' => 'wallet-deleted']);
        }
        return redirect()->back()->with('status', 'Wallet deleted.');
    }
}
