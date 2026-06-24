<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\WeddingCardController;
use App\Http\Controllers\EventScheduleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\RSVPManagerController;
use App\Http\Controllers\CustomizationController;
use App\Http\Controllers\WeddingController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\PublicWeddingController;
use App\Http\Controllers\WeddingPublishController;
use App\Http\Controllers\PaystackPaymentController;
use App\Http\Controllers\PaystackWebhookController;
use App\Http\Controllers\AdminController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome');
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::view('/faq', 'faq');

Auth::routes(['verify' => true]);

Route::middleware(['verified'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::prefix('user')->group(function () {
        Route::get('/weddings', [WeddingController::class, 'index']);
        Route::get('/weddings/create', [WeddingController::class, 'create']);
        Route::post('/weddings/create', [WeddingController::class, 'store'])->name('weddings.store');
    });

    Route::prefix('{wedding:slug}')->group(function () {
        Route::get('/wedding/preview', [WeddingController::class, 'show']);
        Route::get('/weddings/edit', [WeddingController::class, 'edit'])->name('weddings.edit');
        Route::get('/wedding-card', [WeddingCardController::class, 'index']);
        Route::post('/wedding-card', [WeddingCardController::class, 'store'])->name('wedding-card.save');
        Route::get('/wedding-card/download', [WeddingCardController::class, 'download'])->name('wedding-card.download');
        Route::get('/wedding-card/share', [WeddingCardController::class, 'share'])->name('wedding-card.share');

        Route::get('/event-schedule', [EventScheduleController::class, 'index']);
        Route::get('/gallery', [GalleryController::class, 'index']);
        Route::get('/venue-directions', [VenueController::class, 'index']);
        Route::get('/rsvp-manager', [RSVPManagerController::class, 'index']);
        Route::get('/customize-page', [CustomizationController::class, 'index']);
        Route::get('/billing', [SubscriptionController::class, 'index']);
    });

});

Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

Route::get('/{wedding:slug}', [PublicWeddingController::class, 'showWedding']);

Route::post('/weddings/{wedding}/publish', [WeddingPublishController::class, 'publish'])
    ->name('weddings.publish');

Route::post('/payments/paystack/initialize', [PaystackPaymentController::class, 'initialize'])
    ->name('paystack.initialize');

Route::get('/payments/paystack/webhook', [PaystackWebhookController::class, 'handle'])
    ->name('paystack.webhook');

    Route::get('/weddings/not-publish', [WeddingPublishController::class, 'notPublish'])
    ->name('weddings.unpublished');

    Route::prefix('admin')->group(function () {
        Route::get('/home', [AdminController::class, 'index'])->name('admin.home');
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/users/{user}', [AdminController::class, 'singleUser'])->name('admin.users.show');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::get('/users/{user}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
        
        Route::get('/weddings', [AdminController::class, 'weddings'])->name('admin.weddings');
        Route::get('/weddings/{wedding}', [AdminController::class, 'singleWedding'])->name('admin.weddings.show');
        Route::post('/weddings/{wedding}/update-details', [AdminController::class, 'updateWeddingDetails'])->name('admin.weddings.update_details');
        Route::get('/payments', [AdminController::class, 'payments'])->name('admin.payments');

        Route::post('/users/{user}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::post('/weddings/{wedding}/update', [AdminController::class, 'updateWedding'])->name('admin.wedding.update');
        Route::delete('/weddings/{wedding}/delete', [AdminController::class, 'deleteWedding'])->name('admin.wedding.delete');
    });
    

Route::post('/contact', [App\Http\Controllers\ContactController::class, 'submit'])->name('contact.submit');


