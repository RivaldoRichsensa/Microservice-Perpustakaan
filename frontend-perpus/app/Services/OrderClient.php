<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderClient
{
    public function __construct(private Request $request) {}

    private function token(): string
    {
        return (string) $this->request->cookie('access_token');
    }

    public function getBooks()
    {
        $base = rtrim(config('services.order.url'), '/');

        return Http::acceptJson()
            ->withToken($this->token()) // Authorization: Bearer <token>
            ->get($base . '/library/books');
    }
}
