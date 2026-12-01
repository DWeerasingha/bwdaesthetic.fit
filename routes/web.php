<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProgressController;
use App\Http\Controllers\Admin\TestimonialController;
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

Route::prefix(config('admin.path'))
    ->name('admin.')
    ->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

        Route::middleware('auth')->group(function () {
            Route::get('/', fn () => redirect()->route('admin.profile'))->name('dashboard');
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

            Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
            Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

            Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
            Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
            Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
            Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

            Route::get('/payments', [PaymentController::class, 'index'])->name('payments');
            Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
            Route::post('/payments/clients/{client}/register', [PaymentController::class, 'register'])->name('payments.register');
            Route::post('/payments/{payment}/plan-sent', [PaymentController::class, 'markPlanSent'])->name('payments.plan-sent');
            Route::post('/payments/clients/{client}/ended-noted', [PaymentController::class, 'markEndedNoted'])->name('payments.ended-noted');

            Route::get('/progress', [ProgressController::class, 'index'])->name('progress');

            Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials');
            Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
            Route::patch('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
            Route::post('/testimonials/{testimonial}/move-up', [TestimonialController::class, 'moveUp'])->name('testimonials.move-up');
            Route::post('/testimonials/{testimonial}/move-down', [TestimonialController::class, 'moveDown'])->name('testimonials.move-down');
            Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
        });
    });
