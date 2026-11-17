<?php
namespace App\Http\Controllers;

use App\Services\ProxyService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Collection;

class ProxyController extends Controller
{
    protected ProxyService $proxy;

    public function __construct(ProxyService $proxy)
    {
        $this->proxy = $proxy;
    }

    protected function token(): ?string
    {
        return session('api_token');
    }

    protected function storeToken(string $token): void
    {
        session(['api_token' => $token]);
    }

    protected function normalizeWallets($wallets): Collection
    {
        return collect($wallets)->map(function ($w) {
            $arr = is_object($w) ? (array) $w : (is_array($w) ? $w : []);
            $arr['name'] = $arr['nama_dompet'] ?? $arr['name'] ?? 'Dompet';
            $arr['id'] = $arr['id_dompet'] ?? $arr['id'] ?? null;
            $arr['balance'] = $arr['saldo'] ?? $arr['balance'] ?? 0;
            return ProxyService::toObject($arr);
        });
    }

    protected function normalizeCategories($categories): Collection
    {
        return collect($categories)->map(function ($c) {
            $arr = is_object($c) ? (array) $c : (is_array($c) ? $c : []);
            $arr['name'] = $arr['nama_kategori'] ?? $arr['name'] ?? 'Kategori';
            $arr['id'] = $arr['id_kategori'] ?? $arr['id'] ?? null;
            return ProxyService::toObject($arr);
        });
    }

    protected function view(string $view, array $data = []): View
    {
        $converted = [];
        foreach ($data as $key => $value) {
            if ($value instanceof Collection) {
                $converted[$key] = $value->map(fn($item) => is_array($item) ? ProxyService::toObject($item) : $item);
            } elseif (is_array($value)) {
                $isAssoc = array_keys($value) !== range(0, count($value) - 1);
                if (! $isAssoc && ! empty($value)) {
                    $converted[$key] = collect($value)->map(fn($item) => is_array($item) ? ProxyService::toObject($item) : $item);
                } else {
                    $converted[$key] = ProxyService::toObject($value);
                }
            } else {
                $converted[$key] = $value;
            }
        }

        return view($view, $converted);
    }
}
