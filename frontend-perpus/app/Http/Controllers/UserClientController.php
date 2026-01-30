<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderClientController extends Controller
{
    private function orderBase(): string
    {
        return config('services.order_base', 'http://localhost:3002');
    }

    public function index(Request $request)
    {
        $token = $request->cookie('access_token');
        if (!$token) return redirect('/login')->withErrors('Silakan login dulu.');

        // GANTI '/library/books' sesuai endpoint bener nanti
        $res = Http::acceptJson()
            ->withToken($token)
            ->get($this->orderBase().'/library/books');

        if (!$res->ok()) {
            return view('orders.index', [
                'items' => [],
                'error' => 'Gagal fetch: '.$res->status().' '.$res->body(),
            ]);
        }

        return view('orders.index', [
            'items' => $res->json(),
            'error' => null,
        ]);
    }
}
