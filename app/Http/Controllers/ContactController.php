<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('user.pages.contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string'
        ]);

        // Proses penyimpanan atau pengiriman email
        // Implementasi akan ditambahkan sesuai kebutuhan

        return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
    }
}