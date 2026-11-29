<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/guides', 'guides')->name('guides');

Route::view('/programme', 'programmes')->name('programme');
Route::redirect('/programs', '/programme', 301);

// TODO: Replace placeholder views with dedicated page views when built.
Route::view('/join', 'placeholder', ['title' => 'How to Join'])->name('join');
Route::view('/client-login', 'placeholder', ['title' => 'Client Login'])->name('client-login');
Route::view('/about', 'about')->name('about');
Route::view('/privacy', 'placeholder', ['title' => 'Privacy Policy'])->name('privacy');
Route::view('/terms', 'placeholder', ['title' => 'Terms of Service'])->name('terms');
Route::view('/not-medical-advice', 'placeholder', ['title' => 'Not Medical Advice'])->name('not-medical-advice');
