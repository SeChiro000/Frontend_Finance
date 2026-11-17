<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class UserController extends ProxyController
{
    public function index(Request $request): View
    {
        $token = $this->token();

        // 1. Ambil summary
        $sumResult = $this->proxy->request('GET', 'dashboard/summary', [], $token);
        $summaryData = $sumResult['success'] ? ($sumResult['data'] ?? []) : [];
        $summary = is_array($summaryData) ? $summaryData : (array) $summaryData;
        
        $summary['pengeluaran_per_kategori'] = $summary['pengeluaran_per_kategori'] ?? [];
        $summary['target_tabungan'] = $summary['target_tabungan'] ?? [];
        $summary['total_saldo'] = $summary['total_saldo'] ?? 0;
        $summary['total_pemasukan_bulan_ini'] = $summary['total_pemasukan_bulan_ini'] ?? 0;
        $summary['total_pengeluaran_bulan_ini'] = $summary['total_pengeluaran_bulan_ini'] ?? 0;

        // 2. Ambil list dompet dari /api/dompet
        $walletResult = $this->proxy->request('GET', 'dompet', [], $token);
        $walletData = $walletResult['success'] ? ($walletResult['data'] ?? []) : [];
        
        $walletsList = [];
        if (isset($walletData['data']) && is_array($walletData['data'])) {
            $walletsList = $walletData['data'];
        } elseif (is_array($walletData)) {
            $walletsList = $walletData;
        }

        $wallets = collect($walletsList);

        return $this->view('dashboard', [
            'summary' => $summary,
            'wallets' => $wallets,
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        $result = $this->proxy->request('GET', 'dashboard/summary', [], $this->token());
        if (! $result['success']) {
            return response()->json([
                'message' => $result['message'],
            ], $result['status']);
        }
        return response()->json($result['data']);
    }
}
