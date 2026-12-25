<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\API\Newsletter\NewsletterController;
use App\Http\Controllers\API\Page\ApiPageController;
use App\Http\Controllers\API\ApiContactUsController;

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

Route::prefix('v1')->group(function () {
    Route::middleware(['auth:api', 'auth.passport'])->get('/user', function (Request $request) {
        return $request->user();
    });

    // get page details
    Route::get('/get-page-details/{slug}', [ApiPageController::class, 'getPageDetails'])->name('api.page.details');

    //contact us api
    Route::post('/contact-us', [ApiContactUsController::class, "contactUs"]);

    // menu and menu item
    Route::get('/get-active-menus', [ApiPageController::class, "getActiveMenus"]);

    // get footers
    Route::get('/get-active-footer-menus', [ApiPageController::class, "getActiveFooterMenus"]);
    Route::get('/get-settings', [ApiPageController::class, "getSettings"]);

    // news later
    Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe']);
    Route::get('/newsletter/verify/{token}', [NewsletterController::class, 'verify']);
});
