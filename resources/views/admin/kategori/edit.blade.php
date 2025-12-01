@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Edit Kategori</h1>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('kategori.update', $kategori) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $kategori->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
