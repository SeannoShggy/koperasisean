<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // daftar transaksi
    public function index()
    {
        $transactions = Transaction::withCount('items')
            ->latest()
            ->get();

        return view('admin.transaksi.index', compact('transactions'));
    }

    // detail transaksi
    public function show(Transaction $transaksi)
    {
        $transaksi->load('items.product', 'user');

        return view('admin.transaksi.show', compact('transaksi'));
    }

    // ini dipakai nanti kalau order dari halaman sembako
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'  => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'items'          => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $transaction = Transaction::create([
                'user_id'        => auth()->id(), // atau null kalau dari front-end publik
                'customer_name'  => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'total'          => 0,
                'status'         => 'pending',
            ]);

            $total = 0;

            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);

                $qty   = $itemData['qty'];
                $price = $product->price;
                $subtotal = $qty * $price;

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $product->id,
                    'qty'            => $qty,
                    'price'          => $price,
                    'subtotal'       => $subtotal,
                ]);

                // kurangi stok produk
                $product->decrement('stock', $qty);

                $total += $subtotal;
            }

            $transaction->update(['total' => $total]);

            DB::commit();

            // kalau nanti dipanggil dari front-end, bisa balikin json
            return redirect()
                ->route('transaksi.show', $transaction->id)
                ->with('success', 'Transaksi berhasil dibuat');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->with('error', 'Terjadi kesalahan saat menyimpan transaksi');
        }
    }

    // ubah status (lunas / batal) - nanti bisa dipakai di admin
    public function update(Request $request, Transaction $transaksi)
    {
        $request->validate([
            'status' => 'required|in:pending,lunas,batal',
        ]);

        $transaksi->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status transaksi diupdate');
    }

    public function destroy(Transaction $transaksi)
    {
        $transaksi->delete();
        return back()->with('success', 'Transaksi dihapus');
    }
}
