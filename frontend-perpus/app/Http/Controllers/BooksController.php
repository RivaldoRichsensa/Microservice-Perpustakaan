<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BooksController extends Controller
{
    private function orderBase(): string
    {
        return config('services.order_base', 'http://localhost:3002');
    }

    public function index(Request $request)
    {
        $token = $request->cookie('access_token');
        if (!$token) return redirect('/login')->withErrors('Silakan login dulu.');

        $res = Http::acceptJson()
            ->withToken($token) // kalau endpoint books public, boleh hapus baris ini
            ->get($this->orderBase().'/library/books');

        if (!$res->ok()) {
            return view('books.index', [
                'items' => [],
                'error' => 'Gagal ambil books: '.$res->status().' '.$res->body(),
            ]);
        }

        return view('books.index', [
            'items' => $res->json() ?? [],
            'error' => null,
        ]);
    }
}
