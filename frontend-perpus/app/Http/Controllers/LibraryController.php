<?php

namespace App\Http\Controllers;

use App\Services\OrderClient;

class LibraryController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    public function books(OrderClient $client)
    {
        $res = $client->getBooks();

        if ($res->status() === 401) {
            return redirect()->route('login.form')
                ->withErrors(['auth' => 'Session habis / token invalid. Login lagi.']);
        }

        if (!$res->successful()) {
            abort(502, 'Order-service error: ' . $res->body());
        }

        $books = $res->json();
        return view('library.books', compact('books'));
    }
}
