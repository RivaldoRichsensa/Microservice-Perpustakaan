<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    private function orderServiceBase(): string
    {
        // langsung ke order-service (sementara, tanpa gateway)
        return config('services.order_service_base', 'http://localhost:3002');
    }
    private function gatewayBase(): string
    {
        return config('services.gateway_base', 'http://localhost:8088');
    }

    public function index(Request $request)
    {
        $token = $request->cookie('access_token');

        $me = null;
        if ($token) {
            $res = Http::acceptJson()
                ->withToken($token)
                ->get($this->gatewayBase() . '/auth/me');

            if ($res->ok()) $me = $res->json();
        }

        return view('dashboard.index', [
            'me' => $me,
            ]);
        }
    public function orders(Request $request)
    {

        // coba beberapa endpoint umum (pilih yang ada di projectmu)
        $candidates = [
            '/orders',
            '/order',
            '/api/orders',
        ];

        $orders = null;
        $usedPath = null;
        $error = null;

        foreach ($candidates as $path) {
            $res = Http::acceptJson()
                ->withToken($token) // Authorization: Bearer <token>
                ->get($this->orderServiceBase() . $path);

            if ($res->successful()) {
                $usedPath = $path;
                $orders = $res->json();
                break;
            }

            // simpan error terakhir untuk ditampilkan
            $error = ($res->json('message') ?? $res->body() ?? ('HTTP '.$res->status()));
        }

        if ($orders === null) {
            return view('dashboard.index', [
                'orders' => [],
                'endpoint' => null,
                'error' => 'Gagal ambil orders dari order-service: ' . $error,
            ]);
        }

        // kalau API balikin { data: [...] }
        if (is_array($orders) && array_key_exists('data', $orders) && is_array($orders['data'])) {
            $orders = $orders['data'];
        }

        return view('dashboard.index', [
            'orders' => is_array($orders) ? $orders : [],
            'endpoint' => $usedPath,
            'error' => null,
        ]);
    }
}
