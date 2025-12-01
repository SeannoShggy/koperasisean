<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Koperasi Merah Putih</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
     <link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
     <link rel="stylesheet" href="{{ asset('css/katalog.css') }}">
</head>

<body>

<header id="mainHeader">
    {{-- BRAND --}}
    <div class="brand">
        <img src="/logo.png" alt="Logo">
        <div class="brand-title">
            KOPERASI
            <span>MERAH PUTIH</span>
        </div>
    </div>

    {{-- HAMBURGER (HP) --}}
    <button class="hamburger" id="navToggle">
        <span></span>
        <span></span>
        <span></span>
    </button>

    {{-- MENU --}}
    <nav class="nav-links" id="navMenu">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
            Home
        </a>

        <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">
            Tentang
        </a>
         <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan') ? 'active' : '' }}">
            Layanan
        </a>
        <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
            Kontak Kami
        </a>
        
    </nav>
</header>




<div class="container">
    @yield('content')
</div>

<footer class="footer">
    <div class="footer-container">

        <!-- Logo + Deskripsi -->
        <div class="footer-brand">
            <h2>KOPERASI <br><span>MERAH PUTIH</span></h2>
            <p>Membangun kesejahteraan bersama melalui koperasi yang modern,
                transparan, dan terpercaya.</p>

            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <!-- Tautan Cepat -->
        <div class="footer-links">
            <h4>Tautan Cepat</h4>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('tentang') }}">Tentang Kami</a>
            <a href="{{ route('layanan') }}">Layanan</a>
            <a href="{{ route('kontak') }}">Kontak</a>
        </div>

        <!-- Layanan -->
        <div class="footer-links">
            <h4>Layanan</h4>
            <a href="#">E-Katalog Produk</a>
            <a href="#">Keanggotaan</a>
            <a href="#">Simpan Pinjam</a>
            <a href="#">Konsultasi</a>
        </div>

        <!-- Kontak -->
        <div class="footer-contact">
            <h4>Kontak</h4>
            <p><i class="fas fa-map-marker-alt"></i> Jl. Andir Rt 01 Rw 02 Desa Cukanggenteng</p>
            <p><i class="fas fa-phone"></i> +62 21 1234 5678</p>
            <p><i class="fas fa-envelope"></i> info@koperasimeraputih.id</p>
        </div>

    </div>

    <div class="footer-bottom">© 2025 Koperasi Merah Putih. All rights reserved.</div>
</footer>




<script>
document.addEventListener('DOMContentLoaded', () => {
    const header  = document.getElementById('mainHeader');
    const burger  = document.getElementById('navToggle');
    const layanan = document.getElementById('layananDropdown');

    // buka / tutup sidebar di HP
    burger.addEventListener('click', () => {
        header.classList.toggle('nav-open');
    });

    // expand/collapse submenu Layanan di HP
    layanan.addEventListener('click', (e) => {
        if (window.innerWidth <= 768) {
            e.preventDefault();
            layanan.classList.toggle('open');
        }
    });
});
</script>

</body>
</html>
