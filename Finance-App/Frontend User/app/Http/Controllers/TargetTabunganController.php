<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TargetTabunganController extends ProxyController
{
    public function frontendIndex(Request $request): View|JsonResponse
    {
        $result = $this->proxy->request('GET', 'saving', [], $this->token());
        $targetsData = $result['success'] ? ($result['data'] ?? []) : [];
        $targetsList = isset($targetsData['data']) && is_array($targetsData['data']) ? $targetsData['data'] : (is_array($targetsData) ? $targetsData : []);
        $targets = collect($targetsList);

        if ($request->expectsJson()) {
            return response()->json($targets);
        }
        return $this->view('saving.index', compact('targets'));
    }

    public function frontendCreate(): View
    {
        $result = $this->proxy->request('GET', 'dompet', [], $this->token());
        $walletsData = $result['success'] ? ($result['data'] ?? []) : [];
        $walletsList = isset($walletsData['data']) && is_array($walletsData['data']) ? $walletsData['data'] : (is_array($walletsData) ? $walletsData : []);

        return $this->view('saving.create', ['wallets' => $this->normalizeWallets($walletsList)]);
    }

    public function index(): View
    {
        $result = $this->proxy->request('GET', 'target-tabungan', [], $this->token());
        $targetsData = $result['success'] ? ($result['data'] ?? []) : [];
        $targetsList = isset($targetsData['data']) && is_array($targetsData['data']) ? $targetsData['data'] : (is_array($targetsData) ? $targetsData : []);
        
        return $this->view('target-tabungan.index', ['targets' => collect($targetsList)]);
    }

    public function create(): View
    {
        $result = $this->proxy->request('GET', 'dompet', [], $this->token());
        $dompetData = $result['success'] ? ($result['data'] ?? []) : [];
        $dompetList = isset($dompetData['data']) && is_array($dompetData['data']) ? $dompetData['data'] : (is_array($dompetData) ? $dompetData : []);

        return $this->view('target-tabungan.create', ['dompet' => $this->normalizeWallets($dompetList)]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('POST', 'saving', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Target tabungan created.'], 201);
        }
        return redirect()->route('saving.index');
    }

    public function show(string $targetTabungan): View
    {
        $result = $this->proxy->request('GET', 'target-tabungan/' . $targetTabungan, [], $this->token());
        return $this->view('target-tabungan.show', ['target' => $result['data'] ?? null]);
    }

    public function edit(string $targetTabungan): View
    {
        $result = $this->proxy->request('GET', 'target-tabungan/' . $targetTabungan, [], $this->token());
        $dompetResult = $this->proxy->request('GET', 'dompet', [], $this->token());
        $dompetData = $dompetResult['success'] ? ($dompetResult['data'] ?? []) : [];
        $dompetList = isset($dompetData['data']) && is_array($dompetData['data']) ? $dompetData['data'] : (is_array($dompetData) ? $dompetData : []);

        return $this->view('target-tabungan.edit', [
            'target' => $result['data'] ?? null,
            'dompet' => $this->normalizeWallets($dompetList),
        ]);
    }

    public function update(Request $request, string $targetTabungan): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('PUT', 'target-tabungan/' . $targetTabungan, $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Target tabungan updated.']);
        }
        return redirect()->route('target-tabungan.index');
    }

    public function destroy(string $targetTabungan): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('DELETE', 'target-tabungan/' . $targetTabungan, [], $this->token());
        if (! $result['success']) {
            if (request()->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return redirect()->back()->with('error', $result['message']);
        }
        if (request()->expectsJson()) {
            return response()->json(['message' => 'Target tabungan deleted.']);
        }
        return redirect()->route('target-tabungan.index');
    }
}
