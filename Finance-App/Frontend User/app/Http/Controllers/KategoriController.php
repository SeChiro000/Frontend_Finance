<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KategoriController extends ProxyController
{
    public function frontendIndex(Request $request): View|JsonResponse
    {
        $result = $this->proxy->request('GET', 'categories', [], $this->token());
        $categoriesData = $result['success'] ? ($result['data'] ?? []) : [];
        $categoriesList = isset($categoriesData['data']) && is_array($categoriesData['data']) ? $categoriesData['data'] : (is_array($categoriesData) ? $categoriesData : []);
        $categories = collect($categoriesList);

        if ($request->expectsJson()) {
            return response()->json($categories);
        }
        return $this->view('transactions.categories', ['categories' => $categories]);
    }

    public function index(Request $request): View|JsonResponse
    {
        $result = $this->proxy->request('GET', 'categories', [], $this->token());
        $categoriesData = $result['success'] ? ($result['data'] ?? []) : [];
        $categoriesList = isset($categoriesData['data']) && is_array($categoriesData['data']) ? $categoriesData['data'] : (is_array($categoriesData) ? $categoriesData : []);
        $categories = collect($categoriesList);

        if ($request->expectsJson()) {
            return response()->json($categories);
        }
        return $this->view('kategori.index', ['kategori' => $categories]);
    }

    public function create(): View
    {
        return $this->view('kategori.create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('POST', 'categories', $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Kategori berhasil ditambahkan.', 'kategori' => $result['data']], 201);
        }
        return redirect()->route('kategori.index')->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function show(string $kategori): View
    {
        $result = $this->proxy->request('GET', 'categories/' . $kategori, [], $this->token());
        return $this->view('kategori.show', ['kategori' => $result['data'] ?? null]);
    }

    public function edit(string $kategori): View
    {
        $result = $this->proxy->request('GET', 'categories/' . $kategori, [], $this->token());
        return $this->view('kategori.edit', ['kategori' => $result['data'] ?? null]);
    }

    public function update(Request $request, string $kategori): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('PUT', 'categories/' . $kategori, $request->all(), $this->token());
        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return back()->with('error', $result['message']);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Kategori berhasil diperbarui.']);
        }
        return redirect()->route('kategori.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $kategori): RedirectResponse|JsonResponse
    {
        $result = $this->proxy->request('DELETE', 'categories/' . $kategori, [], $this->token());
        if (! $result['success']) {
            if (request()->expectsJson() || request()->wantsJson()) {
                return response()->json(['message' => $result['message']], $result['status']);
            }
            return redirect()->route('kategori.index')->withErrors(['message' => $result['message']]);
        }
        if (request()->expectsJson()) {
            return response()->json(['message' => 'Kategori berhasil dihapus.']);
        }
        return redirect()->route('kategori.index')->with('status', 'Kategori berhasil dihapus.');
    }
}
