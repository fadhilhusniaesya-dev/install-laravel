<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman utama (Landing Page).
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        return view('index');
    }

    /**
     * Menampilkan halaman formulir pendaftaran.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function form(): View
    {
        return view('form');
    }

    /**
     * Menampilkan halaman ucapan selamat datang setelah submit form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Contracts\View\View
     */
    public function welcome(Request $request): View
    {
        // Mengambil data input dari request form
        $firstName = $request->input('first_name');
        $lastName  = $request->input('last_name');

        return view('welcome', compact('firstName', 'lastName'));
    }

    /**
     * Menampilkan halaman daftar tabel nilai siswa.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function data(): View
    {
        return view('data');
    }
}

