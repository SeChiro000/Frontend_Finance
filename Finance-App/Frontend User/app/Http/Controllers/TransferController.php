<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransferController extends ProxyController
{
    public function index(): View
    {
        $result = $this->proxy->request('GET', 'dompet', [], $this->token());
        $walletsData = $result['success'] ? ($result['data'] ?? []) : [];
        $walletsList = isset($walletsData['data']) && is_array($walletsData['data']) ? $walletsData['data'] : (is_array($walletsData) ? $walletsData : []);
        
        return $this->view('transfer', ['wallets' => $this->normalizeWallets($walletsList)]);
    }

    public function frontendRecipients(): JsonResponse
    {
        $result = $this->proxy->request('GET', 'transfer/recipients', ['query' => request('query')], $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json($result['data']);
    }

    public function searchRecipients(): JsonResponse
    {
        $result = $this->proxy->request('GET', 'transfer/recipients/search', ['query' => request('query')], $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json($result['data']);
    }

    public function create(): View
    {
        $result = $this->proxy->request('GET', 'dompet', [], $this->token());
        $walletsData = $result['success'] ? ($result['data'] ?? []) : [];
        $walletsList = isset($walletsData['data']) && is_array($walletsData['data']) ? $walletsData['data'] : (is_array($walletsData) ? $walletsData : []);
        $normalizedWallets = $this->normalizeWallets($walletsList);

        return $this->view('transfer.create', [
            'dompet' => $normalizedWallets,
            'dompetPengirim' => $normalizedWallets,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('POST', 'transfer', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Transfer created.'], 201);
        }
        return redirect()->route('transfer.index');
    }

    public function show(string $transfer): View
    {
        $result = $this->proxy->request('GET', 'transfer/' . $transfer, [], $this->token());
        return $this->view('transfer.show', ['transfer' => $result['data'] ?? null]);
    }
}
