<?php

namespace App\Http\Controllers;

use App\Services\GatewayClient;
use Illuminate\Http\Request;

class OrderWebController extends Controller
{
    public function create()
    {
        return view('orders.create', [
            'userId' => session('userId'),
            'email' => session('email'),
        ]);
    }

    public function store(Request $request, GatewayClient $gw)
    {
        $validated = $request->validate([
            'productId' => ['required','integer','min:1'],
            'quantity'  => ['required','integer','min:1'],
        ]);

        $userId = session('userId');
        if (!$userId) {
            return redirect()->route('auth.register')->with('error', 'Silakan registrasi dulu (userId belum ada di session).');
        }

        $result = $gw->createOrder(
            (int)$validated['productId'],
            (int)$validated['quantity'],
            (int)$userId
        );

        if (!$result['ok']) {
            return back()->withInput()->with('error', 'Gagal create order. ' . json_encode($result['body']));
        }

        return back()->with('success', 'Order/Peminjaman berhasil dibuat! Response: ' . json_encode($result['data']));
    }
}
