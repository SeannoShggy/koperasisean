@extends('layouts.main')
@section('title','Kontak')

@section('content')
<div class="contact-page">

    {{-- HEADER --}}
    <div class="contact-header">
        <h1>Hubungi <span>Kami</span></h1>
        <p>
            Ada pertanyaan? Tim kami siap membantu Anda. Hubungi kami melalui formulir di bawah ini
            atau informasi kontak yang tersedia.
        </p>
    </div>

    {{-- GRID 2 KOLOM --}}
    <div class="contact-grid">

        {{-- KOLOM KIRI – INFORMASI KONTAK --}}
        <div class="contact-left">
            <h2>Informasi Kontak</h2>

            <div class="contact-card">
                <div class="icon-circle">📍</div>
                <div>
                    <h3>Alamat</h3>
                    <p>Jl. Andir Rt 01 Rw 02 Desa Cukanggenteng</p>
                </div>
            </div>

            <div class="contact-card">
                <div class="icon-circle">📞</div>
                <div>
                    <h3>Telepon</h3>
                    <p>+62 21 1234 5678</p>
                </div>
            </div>

            <div class="contact-card">
                <div class="icon-circle">✉️</div>
                <div>
                    <h3>Email</h3>
                    <p>info@koperasimerahputih.id</p>
                </div>
            </div>

            <div class="contact-card">
                <div class="icon-circle">🕒</div>
                <div>
                    <h3>Jam Operasional</h3>
                    <p>Senin – Jumat: 08.00 – 17.00 WIB</p>
                </div>
            </div>

            {{-- BOX MAP / LOKASI --}}
            <div class="contact-map-box">
                <div class="map-placeholder">
                    <div class="map-pin">📍</div>
                    <p>Lokasi Koperasi</p>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN – FORM KIRIM PESAN --}}
        <div class="contact-right">
            <h2>Kirim Pesan</h2>

            <form class="contact-form" action="#" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap Anda">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="email@example.com">
                </div>

                <div class="form-group">
                    <label>Subjek</label>
                    <input type="text" name="subjek" placeholder="Subjek pesan Anda">
                </div>

                <div class="form-group">
                    <label>Pesan</label>
                    <textarea name="pesan" rows="5" placeholder="Tulis pesan Anda di sini..."></textarea>
                </div>

                <button type="submit" class="btn-contact-submit">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
