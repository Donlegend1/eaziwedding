<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\WeddingCardController;
use App\Http\Controllers\EventScheduleController;
use App\Http\Controllers\RSVPManagerController;
use App\Http\Controllers\WeddingController;
use App\Http\Controllers\PublicWeddingController;
use App\Http\Controllers\WeddingPublishController;
use App\Http\Controllers\PaystackWebhookController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SitemapController;

Route::view('/', 'welcome');
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::view('/faq', 'faq');

Auth::routes(['verify' => true]);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/user/weddings', [WeddingController::class, 'index'])->name('weddings.index');
    Route::get('/user/weddings/create', [WeddingController::class, 'create']);
    Route::post('/user/weddings/create', [WeddingController::class, 'store'])->name('weddings.store');
    Route::delete('/user/weddings/{wedding:slug}', [WeddingController::class, 'destroy'])
        ->middleware('owns.wedding')
        ->name('weddings.destroy');

    Route::prefix('{wedding:slug}')->middleware('owns.wedding')->group(function () {
        Route::get('/wedding/preview', [WeddingController::class, 'show'])->name('weddings.preview');
        Route::get('/weddings/edit', [WeddingController::class, 'edit'])->name('weddings.edit');
        Route::post('/weddings/settings', [WeddingController::class, 'updateSettings'])->name('weddings.settings');
        Route::get('/wedding-card', [WeddingCardController::class, 'index'])->name('wedding-card.index');
        Route::post('/wedding-card', [WeddingCardController::class, 'store'])->name('wedding-card.save');
        Route::get('/event-schedule', [EventScheduleController::class, 'index'])->name('event-schedule.index');
        Route::get('/rsvp-manager', [RSVPManagerController::class, 'index'])->name('rsvp-manager.index');
    });
});

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/{wedding:slug}', [PublicWeddingController::class, 'showWedding'])
    ->middleware('wedding.visible');

Route::post('/weddings/{wedding}/publish', [WeddingPublishController::class, 'publish'])
    ->middleware(['auth', 'verified', 'owns.wedding'])
    ->name('weddings.publish');

Route::get('/payments/paystack/callback', [PaystackWebhookController::class, 'callback'])
    ->name('paystack.callback');

Route::post('/payments/paystack/webhook', [PaystackWebhookController::class, 'webhook'])
    ->name('paystack.webhook');

Route::get('/weddings/not-publish', [WeddingPublishController::class, 'notPublish'])
    ->name('weddings.unpublished');

Route::prefix('admin')->middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/home', [AdminController::class, 'index'])->name('admin.home');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/{user}', [AdminController::class, 'singleUser'])->name('admin.users.show');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

    Route::get('/weddings', [AdminController::class, 'weddings'])->name('admin.weddings');
    Route::get('/weddings/{wedding}', [AdminController::class, 'singleWedding'])->name('admin.weddings.show');
    Route::post('/weddings/{wedding}/update-details', [AdminController::class, 'updateWeddingDetails'])->name('admin.weddings.update_details');
    Route::get('/payments', [AdminController::class, 'payments'])->name('admin.payments');

    Route::post('/users/{user}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/weddings/{wedding}/update', [AdminController::class, 'updateWedding'])->name('admin.wedding.update');
    Route::delete('/weddings/{wedding:id}/delete', [AdminController::class, 'deleteWedding'])->name('admin.wedding.delete');
});

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
