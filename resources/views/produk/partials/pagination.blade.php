@forelse ($products as $product)
    <tr>
        {{-- nomor urut global, bukan per page --}}
        <td>{{ $products->firstItem() + $loop->index }}</td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->category->name ?? '-' }}</td>
        <td>{{ $product->stock }}</td>
        <td>
            @if ($product->status === 'tersedia')
                <span class="badge badge-success">Tersedia</span>
            @else
                <span class="badge badge-danger">Habis</span>
            @endif
        </td>
        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
        <td>
            @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" width="40" height="40"
                     style="object-fit: cover; border-radius: 50%;">
            @else
                -
            @endif
        </td>
        <td class="text-center">
            <a href="{{ route('produk.edit', $product->id) }}"
               class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('produk.destroy', $product->id) }}"
                  method="POST" class="d-inline"
                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center">Belum ada produk</td>
    </tr>
@endforelse
