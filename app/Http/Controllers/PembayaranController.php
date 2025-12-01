<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    // HALAMAN PEMBAYARAN (GET /pembayaran?nama=...&phone=...&payment=...&bank=...&total=...)
    public function index(Request $request)
    {
        $nama    = $request->query('nama');
        $phone   = $request->query('phone');
        $payment = $request->query('payment');   // cash / qris / transfer
        $bank    = $request->query('bank');      // bca / bri / mandiri

        // anggap query `total` = HARGA SEBELUM PPN
        $subtotal = (int) $request->query('total', 0);

        // hitung pajak 10%
        $pajak = (int) round($subtotal * 0.10);

        // total = subtotal + pajak
        $total = $subtotal + $pajak;

        // nomor VA hanya untuk transfer
        $vaNumber = null;
        if ($payment === 'transfer') {
            $vaNumber = '8277' . rand(10000000, 99999999);
        }

        return view('pages.Pembayaran', compact(
            'nama',
            'phone',
            'payment',
            'bank',
            'total',     // ini sekarang 44
            'subtotal',  // ini 40
            'pajak',     // ini 4
            'vaNumber'
        ));
    }

    // SIMPAN TRANSAKSI (POST /pembayaran/submit)
    public function store(Request $request)
    {
        // ambil cart dari session (sesuaikan dengan struktur cart kamu)
        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang kosong, tidak bisa membuat transaksi.');
        }

        $data = $request->validate([
            'nama'    => 'required|string|max:255',
            'phone'   => 'required|string|max:50',
            'total'   => 'required|numeric|min:0', // diharapkan sudah termasuk pajak (44)
            'payment' => 'nullable|string',
            'bank'    => 'nullable|string',
        ]);

        // hitung jumlah item (kalau perlu)
        $totalItems = 0;
        foreach ($cart as $item) {
            $totalItems += $item['qty'];
        }

        // buat transaksi utama
        $transaction = Transaction::create([
            'user_id'        => Auth::id(),         // bisa null kalau tidak login
            'customer_name'  => $data['nama'],
            'customer_phone' => $data['phone'],
            'total'          => $data['total'],     // 44 (sudah dengan PPN)
            'status'         => 'pending',          // atau 'baru'
        ]);

        // buat detail per item
        foreach ($cart as $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id'     => $item['id'],    // pastikan key 'id' ada di session cart
                'qty'            => $item['qty'],
                'price'          => $item['price'],
                'subtotal'       => $item['price'] * $item['qty'],
            ]);
        }

        // simpan dulu daftar item sebelum cart dikosongkan
        $orderItems = array_map(function ($i) {
            return $i['name'] . ' x' . $i['qty'];
        }, $cart);

        // kosongkan keranjang
        session()->forget('cart');

        // redirect balik ke katalog sembako + kirim flash message
        return redirect('/katalog-sembako')->with([
            'order_success' => true,
            'order_name'    => $data['nama'],
            'order_phone'   => $data['phone'],
            'order_total'   => $data['total'],
            'order_payment' => $data['payment'] ?? null,
            'order_bank'    => $data['bank'] ?? null,
            'order_items'   => $orderItems,
        ]);
    }
}
