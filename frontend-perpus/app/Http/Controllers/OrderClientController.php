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

    private function orderEndpointCandidates(): array
    {
        // GANTI sesuai route order-service kamu
        return [
            '/orders',
            '/api/orders',
        ];
    }

    public function index(Request $request)
    {
        $token = $request->cookie('access_token');

        $lastErr = null;
        foreach ($this->orderEndpointCandidates() as $path) {
            $res = Http::asJson()
                ->acceptJson()
                ->withToken($token)
                ->get($this->orderBase().$path);

            if ($res->ok()) {
                $data = $res->json();
                $orders = is_array($data) ? $data : ($data['data'] ?? []);
                return view('orders.index', [
                    'orders' => $orders,
                    'endpoint_used' => $this->orderBase().$path,
                ]);
            }

            $lastErr = "Tried {$this->orderBase()}{$path} -> {$res->status()} {$res->body()}";
        }

        return view('orders.index', [
            'orders' => [],
            'endpoint_used' => null,
            'error' => 'Gagal ambil orders. '.$lastErr,
        ]);
    }

    public function show(Request $request, string $id)
    {
        $token = $request->cookie('access_token');

        // biasanya detail: /orders/:id atau /api/orders/:id
        $paths = array_map(fn($p) => rtrim($p,'/').'/'.$id, $this->orderEndpointCandidates());

        $lastErr = null;
        foreach ($paths as $path) {
            $res = Http::asJson()
                ->acceptJson()
                ->withToken($token)
                ->get($this->orderBase().$path);

            if ($res->ok()) {
                return view('orders.show', [
                    'order' => $res->json(),
                    'endpoint_used' => $this->orderBase().$path,
                ]);
            }
            $lastErr = "Tried {$this->orderBase()}{$path} -> {$res->status()} {$res->body()}";
        }

        return redirect('/orders')->withErrors('Order tidak ditemukan. '.$lastErr);
    }
}
