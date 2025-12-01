<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // helper hitung total
    protected function cartTotal(array $cart): int
    {
        return collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);
    }

    // helper format response JSON
    protected function cartResponse()
{
    $cart  = session('cart', []);
    $total = $this->cartTotal($cart);
    $count = collect($cart)->sum('qty'); // total item

    return response()->json([
        'success' => true,
        'cart'    => array_values($cart),
        'total'   => $total,
        'count'   => $count,
    ]);
}


    // ====== API: Tambah ke keranjang ======
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($request->product_id);

        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += 1;
        } else {
            $cart[$product->id] = [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => $product->price,
                'qty'   => 1,
                'image' => $product->image,
            ];
        }

        session(['cart' => $cart]);

        return $this->cartResponse();
    }

    // ====== API: Data keranjang (untuk saat panel dibuka) ======
    public function data()
    {
        return $this->cartResponse();
    }

    // ====== API: Hapus item dari keranjang ======
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
        ]);

        $cart = session('cart', []);
        unset($cart[$request->product_id]);
        session(['cart' => $cart]);

        return $this->cartResponse();
    }

    public function update(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'type'       => 'required|in:inc,dec', // inc = tambah, dec = kurang
    ]);

    $cart = session('cart', []);

    if (!isset($cart[$request->product_id])) {
        return $this->cartResponse();
    }

    if ($request->type === 'inc') {
        $cart[$request->product_id]['qty'] += 1;
    } else {
        // dec
        $cart[$request->product_id]['qty'] -= 1;
        if ($cart[$request->product_id]['qty'] <= 0) {
            unset($cart[$request->product_id]);
        }
    }

    session(['cart' => $cart]);

    return $this->cartResponse();
}


    // ====== API: Checkout ======
    public function checkout(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang masih kosong.',
            ], 422);
        }

        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'payment_method' => 'required|string|max:50',
        ]);

        DB::beginTransaction();

        try {
            $total = $this->cartTotal($cart);

            // sesuaikan nama kolom di tabel transactions kamu
            $transaction = Transaction::create([
                'user_id'        => auth()->id(), // boleh null kalau nggak pakai auth
                'costumer_name'  => $request->customer_name,
                'costumer_phone' => $request->customer_phone,
                'total'          => $total,
                'status'         => 'selesai',
                'payment_method' => $request->payment_method,
            ]);

            foreach ($cart as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $item['id'],
                    'quantity'       => $item['qty'],
                    'price'          => $item['price'],
                    'subtotal'       => $item['price'] * $item['qty'],
                ]);

                // kurangi stok
                Product::where('id', $item['id'])
                    ->decrement('stock', $item['qty']);
            }

            DB::commit();
            session()->forget('cart');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan.',
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan transaksi.',
            ], 500);
        }
    }
}
