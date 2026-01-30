<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthClientController extends Controller
{
    private function userServiceBase(): string
    {
        return config('services.gateway_base', 'http://localhost:8088');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // ================= LOGIN =================
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string','min:6'],
        ]);

        $res = Http::asJson()
            ->acceptJson()
            ->post($this->userServiceBase().'/auth/login', $data);

        if (!$res->successful()) {
            $msg = $res->json('message') ?? $res->body();
            if (is_array($msg)) $msg = $msg[0] ?? 'Login gagal';
            return back()->withErrors($msg)->withInput();
        }

        $token = $res->json('accessToken');
        if (!$token) return back()->withErrors('Token tidak ditemukan')->withInput();

        return redirect('/dashboard')->withCookie(cookie(
            'access_token',
            $token,
            60 * 24 * 7,
            '/',
            null,
            false,
            true,
            false,
            'Lax'
        ));
    }


    // ================= REGISTER =================
    public function register(Request $request)
{
    $data = $request->validate([
        'email' => ['required','email'],
        'password' => ['required','string','min:6'],
        'name' => ['nullable','string','max:80'],
        'nim' => ['nullable','string','max:30'],
        'prodi' => ['nullable','string','max:80'],
    ]);

    // 1) register
    $reg = Http::asJson()->acceptJson()
        ->post($this->userServiceBase().'/auth/register', $data);

    if (!$reg->successful()) {
        $msg = $reg->json('message') ?? $reg->body();
        if (is_array($msg)) $msg = $msg[0] ?? 'Register gagal';
        return back()->withErrors($msg)->withInput();
    }

    // 2) auto-login
    $login = Http::asJson()->acceptJson()
        ->post($this->userServiceBase().'/auth/login', [
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

    if (!$login->successful()) {
        $msg = $login->json('message') ?? $login->body();
        if (is_array($msg)) $msg = $msg[0] ?? 'Auto login gagal';
        return back()->withErrors($msg)->withInput();
    }

    $token = $login->json('accessToken');
    if (!$token) return back()->withErrors('Token tidak ditemukan')->withInput();

    return redirect('/dashboard')->withCookie(cookie(
        'access_token',
        $token,
        60 * 24 * 7,
        '/',
        null,
        false,
        true,
        false,
        'Lax'
    ));
}
    // ================= LOGOUT =================
    public function logout(Request $request)
    {
        return redirect('/login')->withCookie(cookie()->forget('access_token'));
    }
}