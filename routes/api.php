<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeddingColorsController;
use App\Http\Controllers\PublicWeddingController;
use App\Http\Controllers\WeddingController;
use App\Http\Controllers\WeddingGalleryController;
use App\Http\Controllers\CoupleDetailsController;
use App\Http\Controllers\EventScheduleController;
use App\Http\Controllers\RsvpController;
use App\Http\Controllers\WeddingCardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public Read GET endpoints (published pages, or the owning couple)
Route::middleware(['web', 'wedding.visible'])->group(function () {
    Route::get('/wedding/colors/{slug}', [WeddingColorsController::class, 'getWeddingColors']);
    Route::get('/wedding/gallery/{wedding:slug}', [WeddingGalleryController::class, 'getWeddingGallery']);
    Route::get('/wedding/{slug}', [PublicWeddingController::class, 'getWeddingDetails']);
    Route::get('/wedding/events/{wedding:slug}', [EventScheduleController::class, 'getAll']);
    Route::post('/wedding/{slug}/rsvp', [RsvpController::class, 'store']);
});

// Couple Protected Mutation endpoints
Route::middleware(['web', 'auth', 'owns.wedding'])->group(function () {
    Route::post('/wedding/colors/{wedding}', [WeddingColorsController::class, 'saveColors']);
    Route::post('/wedding/gallery/{wedding:slug}', [WeddingGalleryController::class, 'store']);
    Route::delete('/wedding/gallery/{gallery}', [WeddingGalleryController::class, 'destroy']);
    Route::post('/upload-banner/{wedding}', [WeddingController::class, 'update']);
    Route::post('/weddings/{wedding}', [WeddingController::class, 'update']);
    Route::post('/weddings/couples/{wedding}', [CoupleDetailsController::class, 'update']);
    Route::post('/weddings/{wedding:slug}/love-stories', [CoupleDetailsController::class, 'addLoveStory']);
    Route::post('/weddings/{wedding:slug}/love-story', [CoupleDetailsController::class, 'removeLoveStory']);
    Route::post('/wedding/event/{wedding:slug}', [EventScheduleController::class, 'store']);
    Route::delete('/event/{eventSchedule}', [EventScheduleController::class, 'destroy']);
    Route::post('/weddings/{wedding}/card', [WeddingCardController::class, 'store']);
});








