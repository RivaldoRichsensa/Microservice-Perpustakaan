<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GatewayClient
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.gateway.base_url'), '/');
    }

    /** REGISTER USER */
    public function register(string $email, string $password): array
    {
        $res = Http::acceptJson()->post(
            $this->baseUrl . '/auth/register',
            [
                'email' => $email,
                'password' => $password,
            ]
        );

        if ($res->failed()) {
            throw new \Exception($res->body());
        }

        return $res->json();
    }

    /** CREATE ORDER (PINJAM BUKU) */
    public function createOrder(int $userId, int $bookId, int $qty): array
    {
        $res = Http::acceptJson()->post(
            $this->baseUrl . '/orders',
            [
                'userId' => $userId,
                'productId' => $bookId,
                'quantity' => $qty,
            ]
        );

        if ($res->failed()) {
            throw new \Exception($res->body());
        }

        return $res->json();
    }
}
