<?php

use App\Http\Controllers\API\FacilityController;
use App\Http\Controllers\API\FacilityItemController;
use App\Http\Controllers\API\FoodPackageController;
use App\Http\Controllers\API\HotelFacilitiesController;
use App\Http\Controllers\API\HotelImageController;
use App\Http\Controllers\API\HotelLocationController;
use App\Http\Controllers\API\HotelPolicyController;
use App\Http\Controllers\API\PartnerAuthController;
use App\Http\Controllers\API\PartnerController;
use App\Http\Controllers\API\RoomCategoryController;
use App\Http\Controllers\API\RoomDetailsController;
use App\Http\Controllers\Client\ClientClickedHotel;
use App\Http\Controllers\Client\OfferController;
use App\Http\Controllers\partner\PartnerHotelUpdateController;
use App\Http\Controllers\PartnerPromotionController;
use App\Http\Controllers\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\AdminAuthController;
use App\Http\Controllers\API\HotelController;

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

Route::get('left-offers', [OfferController::class, 'left_offers']);
Route::get('middle-offers', [OfferController::class, 'middle_offers']);
Route::get('right-offers', [OfferController::class, 'right_offers']);
Route::post('clicked-hotel', [ClientClickedHotel::class, 'clicked_hotel']);
Route::post('search-result', [SearchController::class, 'search_result']);
Route::get('live-search/{location}', [SearchController::class, 'live_search']);

Route::controller(AuthController::class)->group(function(){
    Route::post('user-login', 'user_login');
    Route::post('user-register', 'user_register');
});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('user-logout', [AuthController::class, 'user_logout']);
    Route::post('user-change-password', [AuthController::class, 'user_change_password']);
});

//Route::resource('facility', FacilityController::class);

Route::prefix('admin')->group(function () {
Route::post('admin-register', [AdminAuthController::class, 'admin_register']);
Route::post('admin-login', [AdminAuthController::class, 'admin_login']);
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('admin-logout', [AdminAuthController::class, 'admin_logout']);
    Route::resource('hotel', HotelController::class);
    Route::resource('facility', FacilityController::class);
    Route::resource('facility-item', FacilityItemController::class);
    Route::resource('food-package', FoodPackageController::class);
    Route::resource('hotel-facility', HotelFacilitiesController::class);
    Route::resource('hotel-location', HotelLocationController::class);
    Route::resource('hotel-policy', HotelPolicyController::class);
    Route::resource('partner', PartnerController::class);
    Route::resource('room-category', RoomCategoryController::class);

});
});

//Route::resource('room-category', RoomCategoryController::class);

Route::prefix('partner')->group(function () {
    Route::post('partner-login', [PartnerAuthController::class, 'partner_login']);
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('partner-logout', [PartnerAuthController::class, 'partner_logout']);
        Route::resource('room-category', RoomCategoryController::class);
        Route::resource('facility', FacilityController::class);
        Route::resource('facility-item', FacilityItemController::class);
        Route::resource('room-details', RoomDetailsController::class);
        Route::resource('partner-promotion', PartnerPromotionController::class);
        Route::resource('hotel-image', HotelImageController::class);
        Route::get('hotel', [PartnerHotelUpdateController::class, 'hotel']);
        Route::put('update-hotel', [PartnerHotelUpdateController::class, 'update_hotel']);
    });
});
