<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::get('/tentang-kami', function () {
    return view('pages.about');
})->name('about');

Route::get('/layanan', function () {
    return view('pages.services'); 
})->name('services');

Route::view('/artikel', 'pages.static', ['title' => 'Artikel'])->name('articles');
Route::view('/hubungi-kami', 'pages.static', ['title' => 'Hubungi Kami'])->name('contact');

Route::get('/cari', function (\Illuminate\Http\Request $r) {
    return view('pages.search', ['q' => $r->get('q')]);
})->name('search');