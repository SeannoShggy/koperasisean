@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Edit Produk</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            @ul>
        </div>
    @endif

    <form action="{{ route('produk.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control" 
                   value="{{ old('name', $product->name) }}" required>
        </div>

        {{-- Kategori --}}
        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ $product->category_id == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- Stok --}}
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" 
                   value="{{ old('stock', $product->stock) }}" min="0" required>
            <small>Status akan otomatis berubah berdasarkan stok</small>
        </div>

        {{-- Harga --}}
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" 
                   value="{{ old('price', $product->price) }}" min="0" required>
        </div>

        {{-- Gambar --}}
        <div class="mb-3">
            <label>Gambar Produk</label><br>
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" width="80" class="mb-2"><br>
            @endif
            <input type="file" name="image" class="form-control">
            <small>Kosongkan jika tidak ingin mengubah gambar</small>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
