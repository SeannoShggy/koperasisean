@extends('layouts.main')
@section('title','Layanan')

@section('content')
   <section id="layanan" class="services-section">
    <div class="services-header">
        <h1>Layanan <span>Kami</span></h1>
        <p>
            Koperasi Merah Putih menyediakan layanan yang membantu kebutuhan sehari-hari 
            anggota, mulai dari kebutuhan pokok hingga akses internet yang terjangkau dan stabil.
        </p>
    </div>

    <div class="services-grid">

        <!-- Layanan Sembako -->
        <div class="service-card">
            <div class="service-icon">
                🛒
            </div>
            <h2>Produk Sembako</h2>
            <p>
                Penyediaan berbagai kebutuhan pokok seperti beras, gula, minyak, dan bahan 
                pangan lainnya dengan harga terjangkau bagi anggota koperasi.
            </p>
           <a href="{{ route('katalog.sembako') }}" class="service-btn">
                Lihat Katalog Sembako
            </a>
           
        </div>

        <!-- Layanan Wifi -->
        <div class="service-card">
            <div class="service-icon">
                📶
            </div>
            <h2>Layanan Wifi</h2>
            <p>
                Layanan internet wifi koperasi dengan paket hemat untuk rumah, usaha kecil, 
                maupun fasilitas umum di lingkungan anggota.
            </p>
            <a href="/katalog-wifi" class="service-btn">
                Lihat Katalog Wifi
            </a>
           
        </div>

    </div>
</section>

@endsection
