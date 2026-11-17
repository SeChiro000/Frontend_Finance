<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use ArrayAccess;
use Countable;
use IteratorAggregate;
use Traversable;
use ArrayIterator;
use stdClass;

class ProxyService
{
    protected string $baseUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('FRIEND_API_BASE', 'https://sinuous-fame-jazz.ngrok-free.dev/api'), '/');
        $this->timeout = (int) env('FRIEND_API_TIMEOUT', 5); // Fail fast (5 seconds) if ngrok is offline
    }

    public static function setToken(string $token): void
    {
        session(['api_token' => $token]);
    }

    public static function toObject($data)
    {
        if (is_array($data)) {
            $isAssoc = array_keys($data) !== range(0, count($data) - 1);
            if ($isAssoc || empty($data)) {
                return new class($data) extends stdClass implements ArrayAccess, Countable, IteratorAggregate {
                    public function __construct(array $arr) {
                        foreach ($arr as $k => $v) {
                            $this->$k = ProxyService::toObject($v);
                        }
                    }
                    public function offsetExists($offset): bool { return property_exists($this, $offset); }
                    public function offsetGet($offset): mixed { return $this->$offset ?? null; }
                    public function offsetSet($offset, $value): void { $this->$offset = $value; }
                    public function offsetUnset($offset): void { unset($this->$offset); }
                    public function count(): int { return count(get_object_vars($this)); }
                    public function getIterator(): Traversable { return new ArrayIterator(get_object_vars($this)); }
                };
            } else {
                return collect($data)->map(fn($item) => self::toObject($item));
            }
        }
        return $data;
    }

    public function request(string $method, string $endpoint, array $data = [], ?string $token = null): array
    {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
        
        $headers = [
            'Accept' => 'application/json',
            'ngrok-skip-browser-warning' => 'true',
            'User-Agent' => 'FinanceAppProxy/1.0',
        ];

        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        try {
            $client = Http::withHeaders($headers)
                ->withoutVerifying()
                ->timeout($this->timeout)
                ->connectTimeout(3);

            $response = match (strtoupper($method)) {
                'GET' => $client->get($url, $data),
                'POST' => $client->post($url, $data),
                'PUT' => $client->put($url, $data),
                'PATCH' => $client->patch($url, $data),
                'DELETE' => $client->delete($url, $data),
                default => $client->send($method, $url, ['json' => $data]),
            };

            $status = $response->status();
            $json = $response->json();

            if ($response->successful()) {
                $raw = $json['data'] ?? $json;
                return [
                    'success' => true,
                    'status' => $status,
                    'data' => $raw,
                    'raw' => $json,
                ];
            }

            return [
                'success' => false,
                'status' => $status,
                'message' => $json['message'] ?? $response->body() ?: 'Terjadi kesalahan pada server teman.',
                'errors' => $json['errors'] ?? [],
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'status' => 503,
                'message' => 'Server teman sedang offline / tidak dapat dijangkau (Pastikan ngrok aktif).',
                'errors' => [],
            ];
        }
    }
}
