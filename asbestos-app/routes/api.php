<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\PageController;
use App\Http\Controllers\API\FAQController;
use App\Http\Controllers\API\StateController;
use App\Http\Controllers\API\CityController;
use App\Http\Controllers\API\LeadController;
use App\Http\Controllers\API\LawyerController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



// Lawyer APIs
Route::get('/lawyers', [LawyerController::class, 'index']);
Route::get('/lawyers/search', [LawyerController::class, 'search']); // Must come before {slug} route
Route::get('/lawyers/{slug}', [LawyerController::class, 'show']);



// High-value keyword pages
Route::get('/what-is-asbestos', [PageController::class, 'whatIsAsbestos']); // 22.2K volume
Route::get('/what-does-asbestos-look-like', [PageController::class, 'asbestosLookLike']); // 9.9K volume
Route::get('/when-was-asbestos-banned', [PageController::class, 'whenBanned']); // 6.6K volume
Route::get('/how-to-test-for-asbestos', [PageController::class, 'howToTest']); // 2.9K volume
Route::get('/what-does-asbestos-insulation-look-like', [PageController::class, 'insulationLookLike']); // 2.9K volume

// Content APIs
Route::get('/pages/{slug}', [PageController::class, 'show']);
Route::get('/blog', [PageController::class, 'blog']);
Route::get('/blog/{slug}', [PageController::class, 'blogPost']);
Route::get('/faq', [FAQController::class, 'index']);
Route::get('/faq/{id}', [FAQController::class, 'show']);
Route::get('/faq/search', [FAQController::class, 'search']);

// Geographic APIs
Route::get('/states', [StateController::class, 'index']);
Route::get('/states/{slug}', [StateController::class, 'show']);
Route::get('/cities', [CityController::class, 'index']);
Route::get('/cities/{slug}', [CityController::class, 'show']);
Route::get('/cities/search', [CityController::class, 'search']);

// Lead Capture API
Route::post('/leads', [LeadController::class, 'store']);

// Subscription Management (with session middleware for Filament authentication)
Route::middleware(['web', 'auth:lawyer'])->group(function () {
    Route::post('/subscription/checkout', [App\Http\Controllers\SubscriptionController::class, 'createCheckoutSession']);
    Route::post('/subscription/cancel', [App\Http\Controllers\SubscriptionController::class, 'cancelSubscription']);
});

// Public subscription routes (for Stripe redirects)
Route::get('/subscription/success', [App\Http\Controllers\SubscriptionController::class, 'handleSuccess'])->name('subscription.success');
Route::get('/subscription/cancel', [App\Http\Controllers\SubscriptionController::class, 'handleCancel'])->name('subscription.cancel');

// Stripe Webhooks
Route::post('/webhooks', [App\Http\Controllers\StripeWebhookController::class, 'handleWebhook']);