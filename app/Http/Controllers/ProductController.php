<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar produk + filter + AJAX (tanpa pagination).
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Product::with('category')->orderBy('name');

        // filter nama
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // filter status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $products = $query->get();

        // jika request AJAX -> kirim HTML tbody saja
        if ($request->ajax()) {
            $html = view('produk.partials.table', compact('products'))->render();
            return response()->json(['html' => $html]);
        }

        // load biasa
        return view('produk.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('produk.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $status = $validated['stock'] > 0 ? 'tersedia' : 'habis';

        Product::create([
            'name'        => $validated['name'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'] ?? null,
            'stock'       => $validated['stock'],
            'status'      => $status,
            'price'       => $validated['price'],
            'image'       => $imagePath,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Product $produk)
    {
        $categories = Category::all();
        return view('produk.edit', [
            'product'    => $produk,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Product $produk)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($produk->image) {
                Storage::disk('public')->delete($produk->image);
            }
            $produk->image = $request->file('image')->store('products', 'public');
        }

        $produk->name        = $validated['name'];
        $produk->category_id = $validated['category_id'];
        $produk->description = $validated['description'] ?? null;
        $produk->stock       = $validated['stock'];
        $produk->price       = $validated['price'];
        $produk->status      = $validated['stock'] > 0 ? 'tersedia' : 'habis';

        $produk->save();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Product $produk)
    {
        if ($produk->image) {
            Storage::disk('public')->delete($produk->image);
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }
}
