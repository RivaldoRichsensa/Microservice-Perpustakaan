<?php

namespace App\Http\Controllers;

use App\Services\GatewayClient;
use Illuminate\Http\Request;

class AuthWebController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function doRegister(Request $request, GatewayClient $gw)
    {
        $validated = $request->validate([
            'email' => ['required','email'],
            'password' => ['required','min:6'],
        ]);

        $result = $gw->register($validated['email'], $validated['password']);

        if (!$result['ok']) {
            return back()
                ->withInput()
                ->with('error', 'Gagal register ke gateway. (' . ($result['status'] ?? '-') . ') ' . json_encode($result['body']));
        }

        // Simpan userId di session biar bisa buat order
        session([
            'userId' => $result['data']['userId'] ?? null,
            'email'  => $result['data']['email'] ?? $validated['email'],
        ]);

        return redirect()->route('orders.create')->with('success', 'Registrasi berhasil! Kamu sekarang terdaftar sebagai Anggota.');
    }
}
