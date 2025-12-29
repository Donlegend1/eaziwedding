<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeddingColorsController;
use App\Http\Controllers\PublicWeddingController;
use App\Http\Controllers\WeddingController;
use App\Http\Controllers\WeddingGalleryController;
use App\Http\Controllers\CoupleDetailsController;
use App\Http\Controllers\EventScheduleController;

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

Route::get('/wedding/colors/{slug}', [WeddingColorsController::class, 'getWeddingColors']);
Route::post('/wedding/colors/{slug}', [WeddingColorsController::class, 'saveColors']);
Route::get('/wedding/gallery/{wedding:slug}', [WeddingGalleryController::class, 'getWeddingGallery']);
Route::post(
    '/wedding/gallery/{wedding:slug}',
    [WeddingGalleryController::class, 'store']
);
Route::delete(
    '/wedding/gallery/{gallery}',
    [WeddingGalleryController::class, 'destroy']
);
Route::get('/wedding/{slug}', [PublicWeddingController::class, 'getWeddingDetails']);
Route::post('/upload-banner/{wedding}', [WeddingController::class, 'update']);
Route::post('/weddings/{wedding}', [WeddingController::class, 'update']);
Route::post('/weddings/couples/{wedding}', [CoupleDetailsController::class, 'update']);
Route::post('/weddings/{wedding:slug}/love-stories', [CoupleDetailsController::class, 'addLoveStory']);
Route::post('/weddings/{wedding:slug}/love-story', [CoupleDetailsController::class, 'removeLoveStory']);

Route::get(
    '/wedding/events/{wedding:slug}',
    [EventScheduleController::class, 'getAll']
);

Route::post(
    '/wedding/event/{wedding:slug}',
    [EventScheduleController::class, 'store']
);

Route::delete(
    '/event/{eventSchedule}',
    [EventScheduleController::class, 'destroy']
);








