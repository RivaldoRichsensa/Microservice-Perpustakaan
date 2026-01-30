<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LoansController extends Controller
{
    private function orderBase(): string
    {
        return config('services.order_base', 'http://localhost:3002');
    }

    public function me(Request $request)
    {
        $token = $request->cookie('access_token');
        if (!$token) return redirect('/login')->withErrors('Silakan login dulu.');

        $res = Http::acceptJson()
            ->withToken($token)
            ->get($this->orderBase().'/library/loans/me');

        if (!$res->ok()) {
            return view('loans.me', [
                'items' => [],
                'error' => 'Gagal ambil loans: '.$res->status().' '.$res->body(),
            ]);
        }

        return view('loans.me', [
            'items' => $res->json() ?? [],
            'error' => null,
        ]);
    }
}
