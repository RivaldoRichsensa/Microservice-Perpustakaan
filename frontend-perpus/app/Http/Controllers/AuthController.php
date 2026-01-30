<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GatewayClient;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request, GatewayClient $gateway)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $result = $gateway->register(
            $data['email'],
            $data['password']
        );

        return redirect('/')->with('success', 'User berhasil terdaftar');
    }
}
