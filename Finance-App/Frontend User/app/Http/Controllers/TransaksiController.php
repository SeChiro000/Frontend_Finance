<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransaksiController extends ProxyController
{
    public function frontendIndex(Request $request): View|JsonResponse
    {
        $params = $this->buildFilterParams($request);
        $result = $this->proxy->request('GET', 'transactions', $params, $this->token());
        $transactionsData = $result['success'] ? ($result['data'] ?? []) : [];
        $transactionsList = isset($transactionsData['data']) && is_array($transactionsData['data']) ? $transactionsData['data'] : (is_array($transactionsData) ? $transactionsData : []);

        if ($request->expectsJson()) {
            return response()->json($transactionsList);
        }
        return $this->view('transactions.index', [
            'transactions' => collect($transactionsList),
            ...$this->frontendOptions(),
        ]);
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $params = $this->buildFilterParams($request);
        $result = $this->proxy->request('GET', 'transactions', $params, $this->token());
        if (! $result['success']) {
            return response()->json(['message' => $result['message']], $result['status']);
        }
        return response()->json($result['data']);
    }

    public function frontendCreate(): View
    {
        return $this->view('transactions.create', $this->frontendOptions());
    }

    public function index(Request $request): View
    {
        $params = $this->buildFilterParams($request);
        $result = $this->proxy->request('GET', 'transactions', $params, $this->token());
        $transaksiData = $result['success'] ? ($result['data'] ?? []) : [];
        $transaksiList = isset($transaksiData['data']) && is_array($transaksiData['data']) ? $transaksiData['data'] : (is_array($transaksiData) ? $transaksiData : []);

        return $this->view('transaksi.index', [
            'transaksi' => collect($transaksiList),
            'dompet' => [],
            'kategori' => [],
            'filters' => $params,
        ]);
    }

    public function create(): View
    {
        return $this->view('transaksi.create', $this->frontendOptions());
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('POST', 'transactions', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Transaksi berhasil dibuat.'], 201);
        }
        return redirect()->route('transaksi.index')->with('status', 'Transaksi berhasil dibuat.');
    }

    public function show(string $transaksi): View
    {
        $result = $this->proxy->request('GET', 'transactions/' . $transaksi, [], $this->token());
        return $this->view('transaksi.show', ['transaksi' => $result['data'] ?? null]);
    }

    public function edit(string $transaksi): View
    {
        $result = $this->proxy->request('GET', 'transactions/' . $transaksi, [], $this->token());
        return $this->view('transaksi.edit', [
            'transaksi' => $result['data'] ?? null,
            'dompet' => [],
            'kategori' => [],
        ]);
    }

    public function update(Request $request, string $transaksi): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('PUT', 'transactions/' . $transaksi, $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Transaksi berhasil diperbarui.']);
        }
        return redirect()->route('transaksi.index')->with('status', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(string $transaksi): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('DELETE', 'transactions/' . $transaksi, [], $this->token());
        if (! $result['success']) {
            if (request()->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return redirect()->back()->with('error', $result['message']);
        }
        if (request()->expectsJson()) {
            return response()->json(['message' => 'Transaksi berhasil dihapus.']);
        }
        return redirect()->route('transaksi.index')->with('status', 'Transaksi berhasil dihapus.');
    }

    private function buildFilterParams(Request $request): array
    {
        $params = [];
        if ($request->filled('q')) $params['q'] = $request->input('q');
        if ($request->filled('jenis')) $params['jenis'] = $request->input('jenis');
        if ($request->filled('id_dompet')) $params['id_dompet'] = $request->input('id_dompet');
        if ($request->filled('idkategori')) $params['idkategori'] = $request->input('idkategori');
        if ($request->filled('tanggal_mulai')) $params['tanggal_mulai'] = $request->input('tanggal_mulai');
        if ($request->filled('tanggal_selesai')) $params['tanggal_selesai'] = $request->input('tanggal_selesai');
        if ($request->filled('page')) $params['page'] = $request->input('page');
        if ($request->filled('per_page')) $params['per_page'] = $request->input('per_page');
        return $params;
    }

    private function frontendOptions(): array
    {
        $dompetResult = $this->proxy->request('GET', 'dompet', [], $this->token());
        $kategoriResult = $this->proxy->request('GET', 'categories', [], $this->token());

        $dompetData = $dompetResult['success'] ? ($dompetResult['data'] ?? []) : [];
        $dompetList = isset($dompetData['data']) && is_array($dompetData['data']) ? $dompetData['data'] : (is_array($dompetData) ? $dompetData : []);

        $kategoriData = $kategoriResult['success'] ? ($kategoriResult['data'] ?? []) : [];
        $kategoriList = isset($kategoriData['data']) && is_array($kategoriData['data']) ? $kategoriData['data'] : (is_array($kategoriData) ? $kategoriData : []);

        return [
            'categories' => $this->normalizeCategories($kategoriList),
            'wallets' => $this->normalizeWallets($dompetList),
        ];
    }
}
