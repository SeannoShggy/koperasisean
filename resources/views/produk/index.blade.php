@extends('layouts.admin')
@section('title', 'Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Daftar Produk</h1>
    <a href="{{ route('produk.create') }}" class="btn btn-primary">
        + Tambah Produk
    </a>
</div>

{{-- FILTER + SEARCH (tanpa pagination) --}}
<form id="filter-form" method="GET" action="{{ route('produk.index') }}" class="mb-3">
    <div class="row g-2">

        {{-- Cari Nama Produk --}}
        <div class="col-md-4 mb-2">
            <input type="text" name="search" id="search-input" class="form-control"
                   placeholder="Cari nama produk..."
                   value="{{ request('search') }}">
        </div>

        {{-- Filter Kategori --}}
        <div class="col-md-4 mb-2">
            <select name="category_id" id="category-select" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach($categories as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ request('category_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Filter Status --}}
        <div class="col-md-4 mb-2">
            <select name="status" id="status-select" class="form-control">
                <option value="all" {{ request('status','all') == 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis</option>
            </select>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-header">
        <h6 class="mb-0">Daftar Produk</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px">#</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Harga</th>
                        <th>Gambar</th>
                        <th style="width: 160px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="produk-table-body">
                    @include('produk.partials.table', ['products' => $products])
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        let typingTimer;
        const doneTypingInterval = 300;

        function fetchData() {
            $.ajax({
                url: "{{ route('produk.index') }}",
                type: "GET",
                data: $('#filter-form').serialize(),
                dataType: 'json',
                success: function (res) {
                    $('#produk-table-body').html(res.html);
                },
                error: function (xhr) {
                    console.error(xhr);
                }
            });
        }

        // realtime ketika ngetik nama
        $('#search-input').on('keyup', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(fetchData, doneTypingInterval);
        });

        // change kategori / status
        $('#category-select, #status-select').on('change', fetchData);

        // kalau form di-submit (enter), jangan reload page
        $('#filter-form').on('submit', function (e) {
            e.preventDefault();
            fetchData();
        });
    });
</script>
@endpush
