<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class KatalogSembakoController extends Controller
{
    public function index(Request $request)
    {
        // Mulai query produk + relasi kategori (kalau ada)
        $query = Product::query()->with('category');

        // ===== PENCARIAN NAMA PRODUK =====
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where('name', 'like', "%{$search}%");
        }

        // ===== FILTER KATEGORI =====
        if ($request->filled('kategori')) {
            // category_id di tabel products
            $query->where('category_id', $request->input('kategori'));
        }

        // Ambil produk
        $products = $query->get();

        // Ambil kategori untuk dropdown
        // asumsi tabel categories punya kolom id & name
        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('pages.sembako', [
            'products'   => $products,
            'categories' => $categories,
        ]);
    }
}
