@extends('layouts.navbarkatalog')

@section('title', 'Katalog Sembako')

@section('content')
<section class="katalog-wrapper">
    <div class="katalog-inner">
        {{-- Header kecil di dalam konten --}}
       

        {{-- BAR PENCARIAN + FILTER --}}
        <div class="katalog-filter-bar">
            <form method="GET" class="katalog-filter-form">
                {{-- Input pencarian --}}
               <input
    type="text"
    id="searchInput"
    name="search"
    placeholder="Cari nama produk..."
    class="search-input"
/>


                {{-- Dropdown kategori --}}
                <select name="kategori" class="filter-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ request('kategori') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

            </form>
        </div>

        {{-- LIST PRODUK --}}
        <div class="katalog-list">
            @forelse ($products as $product)
                @php
                    // pakai nama kolom sesuai tabel products
                    $nama   = $product->name;
                    $harga  = $product->price;
                    $stok   = $product->stock;
                    $status = strtolower($product->status);
                    $desc   = $product->description ?? 'Produk berkualitas dari koperasi.';
                    $gambar = $product->image;

                    $isAvailable = $stok > 0 && in_array($status, ['tersedia', 'available']);
                @endphp

               <article class="katalog-card"
         data-name="{{ strtolower($nama) }}">

                    {{-- Kiri: gambar + badge --}}
                    <div class="katalog-left">
                        <div class="katalog-image">
                            @if($gambar)
                                <img src="{{ asset('storage/' . $gambar) }}" alt="{{ $nama }}">
                            @else
                                <div class="katalog-image-placeholder">
                                    {{ strtoupper(substr($nama, 0, 1)) }}
                                </div>
                            @endif

                            <span class="katalog-badge {{ $isAvailable ? 'badge-available' : 'badge-soldout' }}">
                                {{ $isAvailable ? 'Tersedia' : 'Habis' }}
                            </span>
                        </div>
                    </div>

                    {{-- Tengah: nama + deskripsi --}}
                    <div class="katalog-middle">
                        <h3>{{ $nama }}</h3>
                        <p>{{ $desc }}</p>
                    </div>

                    {{-- Kanan: harga + tombol --}}
                    <div class="katalog-right">
    <div class="katalog-price">
        Rp {{ number_format($harga, 0, ',', '.') }}
    </div>

    @if($isAvailable)
        <button
            type="button"
            class="katalog-btn btn-add-to-cart"
            data-id="{{ $product->id }}"
        >
            Tambah
        </button>
    @else
        <button class="katalog-btn katalog-btn-disabled" disabled>Habis</button>
    @endif
</div>

                </article>
            @empty
                <p class="katalog-empty">Belum ada produk yang tersedia.</p>
            @endforelse
        </div>
    </div>
</section>
{{-- LIVE SEARCH / FILTER NAMA PRODUK --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    /* =======================
       1. LIVE SEARCH PRODUK
       ======================= */
    const searchInput = document.getElementById('searchInput');
    const cards       = document.querySelectorAll('.katalog-card');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();

            cards.forEach(card => {
                const name = (card.dataset.name || '').toLowerCase();
                card.style.display = name.includes(keyword) ? '' : 'none';
            });
        });
    }

    /* =======================
       2. KERANJANG AJAX
       ======================= */
    const csrfToken      = '{{ csrf_token() }}';
    const cartPanel      = document.getElementById('cartPanel');
    const cartOverlay    = document.getElementById('cartOverlay');
    const cartItemsEl    = document.getElementById('cartItems');
    const cartTotalEl    = document.getElementById('cartTotal');
    const cartToggleBtn  = document.getElementById('cartToggleBtn');
    const cartCloseBtn   = document.getElementById('cartCloseBtn');
    const checkoutBtn    = document.getElementById('checkoutBtn');
    const cartBadge      = document.getElementById('cartBadge'); // <span> di icon keranjang

    function formatRupiah(angka) {
        return 'Rp ' + (angka ?? 0).toLocaleString('id-ID');
    }

    // update angka badge di icon keranjang
    function updateCartBadge(count) {
        if (!cartBadge) return;

        if (!count || count <= 0) {
            cartBadge.style.display = 'none';
        } else {
            cartBadge.style.display = 'flex';
            cartBadge.textContent   = count;
        }
    }

    // animasi gambar → icon keranjang
    function flyToCart(button) {
        if (!cartToggleBtn) return;

        const card = button.closest('.katalog-card');
        const img  = card ? card.querySelector('.katalog-image img') : null;
        if (!img) return;

        const imgRect  = img.getBoundingClientRect();
        const cartRect = cartToggleBtn.getBoundingClientRect();

        const clone = img.cloneNode(true);
        clone.style.position    = 'fixed';
        clone.style.left        = imgRect.left + 'px';
        clone.style.top         = imgRect.top + 'px';
        clone.style.width       = imgRect.width + 'px';
        clone.style.height      = imgRect.height + 'px';
        clone.style.borderRadius= '999px';
        clone.style.zIndex      = 3000;
        clone.style.transition  = 'transform 0.6s ease, opacity 0.6s ease';
        document.body.appendChild(clone);

        const translateX = cartRect.left + cartRect.width / 2 - (imgRect.left + imgRect.width / 2);
        const translateY = cartRect.top + cartRect.height / 2 - (imgRect.top + imgRect.height / 2);

        requestAnimationFrame(() => {
            clone.style.transform = `translate(${translateX}px, ${translateY}px) scale(0.2)`;
            clone.style.opacity   = '0';
        });

        clone.addEventListener('transitionend', () => clone.remove());
    }

    function openCart() {
        if (!cartPanel || !cartOverlay) return;
        cartPanel.classList.add('open');
        cartOverlay.classList.add('open');
    }

    function closeCart() {
        if (!cartPanel || !cartOverlay) return;
        cartPanel.classList.remove('open');
        cartOverlay.classList.remove('open');
    }

    // render isi keranjang + total + badge
    function renderCart(items, total, count) {
        if (!items || items.length === 0) {
            cartItemsEl.innerHTML      = '<p class="katalog-empty">Keranjang masih kosong.</p>';
            cartTotalEl.textContent    = formatRupiah(0);
            updateCartBadge(0);
            return;
        }

        cartItemsEl.innerHTML = '';
        items.forEach(item => {
            const div = document.createElement('div');
            div.className = 'cart-item';
            div.innerHTML = `
                <div>
                    ${item.image 
                        ? `<img src="{{ asset('storage') }}/${item.image}" alt="${item.name}">`
                        : `<div style="width:56px;height:56px;border-radius:8px;background:#fee2e2;display:flex;align-items:center;justify-content:center;font-weight:700;">
                               ${item.name.charAt(0).toUpperCase()}
                           </div>`
                    }
                </div>
                <div>
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-price">${formatRupiah(item.price)} x ${item.qty}</div>

                    <div class="cart-qty-control" data-id="${item.id}">
                        <button class="cart-qty-btn" data-type="dec" data-id="${item.id}">-</button>
                        <span class="cart-qty-value">${item.qty}</span>
                        <button class="cart-qty-btn" data-type="inc" data-id="${item.id}">+</button>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;align-items:flex-end;justify-content:space-between;">
                    <span class="cart-item-price">${formatRupiah(item.price * item.qty)}</span>
                    <button class="cart-item-remove" data-id="${item.id}">Hapus</button>
                </div>
            `;
            cartItemsEl.appendChild(div);
        });

        cartTotalEl.textContent = formatRupiah(total);
        updateCartBadge(count);

        // tombol hapus
        cartItemsEl.querySelectorAll('.cart-item-remove').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                fetch('{{ route('cart.remove') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ product_id: id })
                })
                .then(res => res.json())
                .then(data => renderCart(data.cart, data.total, data.count));
            });
        });

        // tombol +/- qty
        cartItemsEl.querySelectorAll('.cart-qty-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id   = this.dataset.id;
                const type = this.dataset.type; // inc atau dec

                fetch('{{ route('cart.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ product_id: id, type: type })
                })
                .then(res => res.json())
                .then(data => renderCart(data.cart, data.total, data.count));
            });
        });
    }

    // buka panel keranjang (klik icon)
    if (cartToggleBtn) {
        cartToggleBtn.addEventListener('click', function () {
            fetch('{{ route('cart.data') }}')
                .then(res => res.json())
                .then(data => renderCart(data.cart, data.total, data.count));
            openCart();
        });
    }

    if (cartCloseBtn) {
        cartCloseBtn.addEventListener('click', closeCart);
    }
    if (cartOverlay) {
        cartOverlay.addEventListener('click', closeCart);
    }

    // tombol "Tambah" di kartu (AJAX + animasi + update badge, TANPA buka panel)
    document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;

            // animasi melayang ke keranjang
            flyToCart(this);

            fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ product_id: id })
            })
            .then(res => res.json())
            .then(data => {
                renderCart(data.cart, data.total, data.count);
                // tidak openCart di sini, biarkan user klik icon keranjang
            });
        });
    });

        // tombol Lanjutkan -> langsung ke halaman pembayaran
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function () {
            const name   = document.getElementById('customerName').value.trim();
            const phone  = document.getElementById('customerPhone').value.trim();
            const method = document.getElementById('paymentMethod').value;

            if (!name || !phone) {
                alert('Nama dan nomor HP wajib diisi.');
                return;
            }

            // ambil bank kalau pilih transfer
            let bank = '';
            if (method === 'transfer') {
                const activeBank = document.querySelector('.bank-card.active');
                if (activeBank) bank = activeBank.dataset.bank; // bca / bri / mandiri
            }

            // ambil total dari "Rp 45.000"
            const totalText = cartTotalEl.textContent.replace(/[Rp.\s]/g, '');
            const total = parseInt(totalText) || 0;

            const baseUrl = "{{ route('pembayaran') }}";

            const url = baseUrl
                + "?nama="    + encodeURIComponent(name)
                + "&phone="   + encodeURIComponent(phone)
                + "&payment=" + encodeURIComponent(method)
                + "&bank="    + encodeURIComponent(bank)
                + "&total="   + total;

            window.location.href = url;
        });
    }

    // pas pertama load, sync badge dengan isi session cart
    fetch('{{ route('cart.data') }}')
        .then(res => res.json())
        .then(data => {
            updateCartBadge(data.count);
        });
});

</script>







{{-- PANEL KERANJANG SLIDE --}}
<div id="cartOverlay" class="cart-overlay"></div>

<div id="cartPanel" class="cart-panel">
    <div class="cart-panel-header">
        <span>Keranjang Belanja</span>
        <button type="button" id="cartCloseBtn">✕</button>
    </div>

    <div id="cartItems" class="cart-panel-body">
        <p class="katalog-empty">Keranjang masih kosong.</p>
    </div>

    <div class="cart-panel-footer">
        <div class="cart-total-row">
            <span>Total:</span>
            <span id="cartTotal">Rp 0</span>
        </div>

        <div class="cart-form">
    <label class="cart-label">Metode Pembayaran</label>
    <select id="paymentMethod" class="cart-input">
        <option value="cash">Cash</option>
        <option value="transfer">Transfer Bank / Virtual Account</option>
        <option value="qris">QRIS</option>
    </select>

    {{-- area tambahan sesuai metode --}}
    <div id="paymentExtra" class="payment-extra">
        {{-- QRIS --}}
        <div id="paymentQris" class="payment-qris" style="display:none;">
            <div class="qris-box">
                {{-- simpan file di public/images/qris-koperasi.png --}}
                <img src="{{ asset('images/qris-koperasi.png') }}" alt="QRIS Koperasi">
                <p>Scan kode QRIS di atas untuk melakukan pembayaran non-tunai.</p>
            </div>
        </div>

        {{-- Virtual Account / Transfer Bank --}}
        <div id="paymentVa" class="payment-va" style="display:none;">
            <div class="bank-list">
                <div class="bank-card active" data-bank="bca">
                    <div class="bank-left">
                        <div class="bank-icon">BCA</div>
                        <div class="bank-info">
                            <div class="bank-name">BCA</div>
                            <div class="bank-desc">Bank Central Asia</div>
                        </div>
                    </div>
                    <div class="bank-check">✔</div>
                </div>

                <div class="bank-card" data-bank="bri">
                    <div class="bank-left">
                        <div class="bank-icon">BRI</div>
                        <div class="bank-info">
                            <div class="bank-name">BRI</div>
                            <div class="bank-desc">Bank Rakyat Indonesia</div>
                        </div>
                    </div>
                    <div class="bank-check">✔</div>
                </div>

                <div class="bank-card" data-bank="mandiri">
                    <div class="bank-left">
                        <div class="bank-icon">MDR</div>
                        <div class="bank-info">
                            <div class="bank-name">Mandiri</div>
                            <div class="bank-desc">Bank Mandiri</div>
                        </div>
                    </div>
                    <div class="bank-check">✔</div>
                </div>
            </div>

            <div class="va-box">
                <div class="va-label">Nomor Virtual Account:</div>
                <div class="va-number" id="vaNumber">8277 0123 4567 8901</div>

                <div class="va-total-row">
                    <span>Total yang harus dibayar</span>
                    <span id="vaTotal">Rp 0</span>
                </div>
            </div>
        </div>
    </div>

    <label class="cart-label">Nama Pembeli</label>
    <input type="text" id="customerName" class="cart-input" placeholder="Nama lengkap">

    <label class="cart-label">Nomor HP</label>
    <input type="text" id="customerPhone" class="cart-input" placeholder="08xxxxxxxxxx">

    <button type="button" id="checkoutBtn" class="cart-checkout-btn">
        Lanjutkan
    </button>
</div>

    </div>
</div>




{{-- POPUP PESANAN BERHASIL --}}
@if(session('order_success'))
<div class="order-popup-overlay" id="orderPopup">
    <div class="order-popup-box">
        <h3>Pesanan Berhasil 🎉</h3>
        <p>Pesanan anda sudah dibuat.</p>
        <p>Silakan kirim konfirmasi pesanan ke WhatsApp admin.</p>

        <div class="order-popup-actions">
            <a href="https://wa.me/6283107812771?text={{ 
    urlencode(
        "📌 *Pesanan Baru Koperasi*\n\n" .
        "Nama   : " . session('order_name') . "\n" .
        "No HP  : " . session('order_phone') . "\n" .
        "Pesanan:\n- " . implode("\n- ", session('order_items') ?? []) . "\n\n" .
        "Total Pembayaran : Rp " . number_format(session('order_total'),0,',','.') . "\n" .
        "Metode Bayar     : " . session('order_payment') .
        (session('order_payment') == 'transfer' ? " (Bank: ".session('order_bank').")" : "") . "\n\n" .
        "Note: Jika pembayaran *QRIS / Transfer*, mohon kirim bukti pembayaran ya 📎"
    ) 
}}" 
target="_blank" 
class="order-popup-wa">
    Chat WhatsApp Admin
</a>


            <button type="button" class="order-popup-close" onclick="document.getElementById('orderPopup').style.display='none'">
                Tutup
            </button>
        </div>
    </div>
</div>
@endif
@endsection