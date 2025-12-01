@extends('layouts.admin')
@section('title', 'Detail Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Detail Transaksi #{{ $transaksi->id }}</h1>
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">
                Informasi Umum
            </div>
            <div class="card-body">
                <p><strong>Tanggal:</strong> {{ $transaksi->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Pelanggan:</strong> {{ $transaksi->customer_name ?? '-' }}</p>
                <p><strong>No. HP:</strong> {{ $transaksi->customer_phone ?? '-' }}</p>
                <p><strong>Dibuat oleh:</strong> {{ $transaksi->user->name ?? '-' }}</p>
                <p><strong>Total:</strong> Rp {{ number_format($transaksi->total, 0, ',', '.') }}</p>
                <p>
                    <strong>Status:</strong>
                    @if($transaksi->status === 'pending')
                        <span class="badge badge-warning">Pending</span>
                    @elseif($transaksi->status === 'lunas')
                        <span class="badge badge-success">Lunas</span>
                    @else
                        <span class="badge badge-danger">Batal</span>
                    @endif
                </p>

                <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" class="mt-3">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Ubah Status</label>
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ $transaksi->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="lunas" {{ $transaksi->status == 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="batal" {{ $transaksi->status == 'batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>
                    <button class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">
                Item Transaksi
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->items as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? '-' }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Total</th>
                                <th>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
