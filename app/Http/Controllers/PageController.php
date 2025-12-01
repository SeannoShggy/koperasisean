<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('pages.home');
    }

    public function tentang() {
        return view('pages.tentang');
    }

    public function layanan() {      // <- ini tambah
        return view('pages.layanan');
    }

    public function kontak() {
        return view('pages.kontak');
    }
}
