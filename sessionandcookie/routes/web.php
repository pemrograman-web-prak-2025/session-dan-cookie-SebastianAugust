<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Models\Buku;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    if (Session::has('user')) {
        return redirect()->route('buku.index');
    }
    return view('login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    if ($username === 'admin' && $password === '123') {
        Session::put('user', $username);
        return redirect()->route('buku.index');
    } else {
        return back()->withErrors(['login' => 'Username atau password salah!']);
    }
});

Route::get('/dashboard', function () {
    if (!Session::has('user')) {
        return redirect('/login');
    }
    $bukus = Buku::all();
    return view('buku.index', compact('bukus'));
})->name('buku.index');

Route::get('/buku/create', function () {
    if (!Session::has('user')) {
        return redirect('/login');
    }
    return view('buku.create');
})->name('buku.create');

Route::middleware(['web'])->group(function () {
    Route::get('/buku', function () {
        if (!Session::has('user')) {
            return redirect()->route('login');
        }

        return view('buku.index');
    })->name('buku.index');

    Route::get('/buku/create', function () {
        if (!Session::has('user')) {
            return redirect()->route('login');
        }

        return view('buku.create');
    })->name('buku.create');
});

Route::post('/logout', function () {
    Session::forget('user');
    return redirect('/login');
})->name('logout');

