<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LibraryClientController extends Controller
{
    private function orderServiceBase(): string
    {
        // order-service langsung (bukan gateway)
        return config('services.order_service_base', 'http://localhost:3002');
    }

    private function tokenOrRedirect(Request $request)
    {
        $token = $request->cookie('access_token');
        if (!$token) return redirect('/login')->withErrors('Silakan login dulu.');
        return $token;
    }

    public function index(Request $request)
    {
        $token = $request->cookie('access_token');

        // default biar blade gak undefined
        $books = [];
        $booksError = null;

        if (!$token) {
            return redirect('/login')->withErrors('Silakan login dulu.');
        }

        $res = Http::acceptJson()
            ->withToken($token)
            ->get($this->orderServiceBase() . '/library/books');

        if ($res->ok()) {
            $books = $res->json() ?? [];
        } else {
            $booksError = $res->json('message') ?? $res->body();
        }

        return view('dashboard.index', compact('books', 'booksError'));
    }

    public function loan(Request $request)
    {
        $token = $this->tokenOrRedirect($request);
        if (!is_string($token)) return $token;

        $data = $request->validate([
            'book_id' => ['required', 'integer'],
        ]);

        // POST /library/loans
        // asumsi payload minimal: { "bookId": 1 }
        $res = Http::asJson()
            ->acceptJson()
            ->withToken($token)
            ->post($this->orderServiceBase() . '/library/loans', [
                'bookId' => (int) $data['book_id'],
            ]);

        if (!$res->ok()) {
            $msg = $res->json('message') ?? $res->body();
            if (is_array($msg)) $msg = $msg[0] ?? 'Gagal pinjam buku.';
            return back()->withErrors('Gagal pinjam: ' . $msg);
        }

        return redirect()->route('dashboard.loans.me')->with('status', 'Berhasil pinjam buku.');
    }

    public function myLoans(Request $request)
    {
        $token = $this->tokenOrRedirect($request);
        if (!is_string($token)) return $token;

        $res = Http::acceptJson()
            ->withToken($token)
            ->get($this->orderServiceBase() . '/library/loans/me');

        $loans = $res->ok() ? ($res->json() ?? []) : [];

        return view('dashboard.loans-me', [
            'loans' => $loans,
            'error' => $res->ok() ? null : ($res->json('message') ?? $res->body()),
        ]);
    }
}
