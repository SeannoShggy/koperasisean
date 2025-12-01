@extends('layouts.main')
@section('title','Home')

@section('content')

<div class="hero">
    <div class="hero-overlay"></div>

    <div class="hero-text">
       <h1 class="home-title">
    Selamat Datang di Koperasi<br>
    <span>Merah Putih</span>
</h1>
        <h3 class="subtitle">
            Koperasi Merah Putih  dirancang sebagai ekosistem ekonomi terpadu di tingkat desa dan kelurahan, menjadikannya sumber utama untuk mendapatkan produk-produk lokal unggulan dan kebutuhan pokok dengan mekanisme yang adil bagi produsen (anggota) dan konsumen.
        </h3>

       <h3 class="subtitle">
            Untuk mendukung misi tersebut dan menghadirkan kemudahan akses di era digital, E-Katalog Koperasi Merah Putih hadir sebagai solusi digital. Platform ini memungkinkan Anda untuk dengan mudah melihat dan menelusuri berbagai jenis produk, informasi harga, serta detail layanan dari anggota koperasi, tanpa harus datang langsung ke kantor. 
         </h3>

      <a href="{{ route('tentang') }}" class="hero-btn">
    Lebih lanjut
</a>
    </div>
</div>

@endsection
