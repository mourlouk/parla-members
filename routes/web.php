<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\CookieConsentController;
use App\Http\Controllers\PaymentsWebhookController;
use App\Http\Controllers\DonationsWebhookController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\SupportController;

use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
});

Route::middleware('guest')->controller(PasswordResetController::class)->group(function () {
    Route::get('/forgot-password', 'request')->name('password.request');
    Route::post('/forgot-password', 'email')->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', 'form')->name('password.reset');
    Route::post('/reset-password', 'update')->middleware('throttle:5,1')->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/membership', [MembershipController::class, 'show'])->name('membership.profile');
    Route::post('/membership/upgrade', [MembershipController::class, 'upgrade'])->name('membership.upgrade');
    Route::post('/membership/profile', [MembershipController::class, 'updateProfile'])->name('membership.profile.update');
    Route::post('/membership/app-code', [MembershipController::class, 'linkApp'])->middleware('throttle:10,1')->name('membership.app_code');
    Route::post('/membership/billing', [MembershipController::class, 'updateBilling'])->name('membership.billing.update');
    // A place in a community paid by a donor (parla-donations)
    Route::get('/membership/place', [PlaceController::class, 'show'])->name('membership.place');
    Route::post('/membership/place', [PlaceController::class, 'ask'])->middleware('throttle:10,1')->name('membership.place.ask');
    Route::post('/membership/place/leave', [PlaceController::class, 'leave'])->middleware('throttle:10,1')->name('membership.place.leave');
    Route::post('/membership/delete', [MembershipController::class, 'destroy'])->middleware('throttle:5,1')->name('membership.delete');
    Route::post('/membership/password', [MembershipController::class, 'updatePassword'])->middleware('throttle:6,1')->name('membership.password');
});

// Webhook endpoint called by payments.parla.gr
// IMPORTANT: exclude from CSRF (see next section)
Route::post('/webhooks/payments/membership', [PaymentsWebhookController::class, 'membershipCallback'])
    ->name('webhooks.payments.membership');
Route::post('/webhooks/donations', DonationsWebhookController::class)->name('webhooks.donations');

// Legal
Route::controller(LegalController::class)->group(function () {
	Route::get('/legal/cookies', 'cookies')->name('legal.cookies');
	Route::get('/legal/privacy', 'privacy')->name('legal.privacy');
	Route::get('/legal/terms', 'terms')->name('legal.terms');
});

// Support
// The tutorials page was never written
Route::redirect('/support/tutorials', '/support/guides');

Route::controller(SupportController::class)->group(function () {
	Route::get('/support/contact', 'contact')->name('support.contact');
	Route::get('/support/faq', 'faq')->name('support.faq');
    Route::get('/support/guides', 'guides')->name('support.guides');
});

// cookie Consent
Route::post('/cookie-consent', [CookieConsentController::class, 'store']);    
