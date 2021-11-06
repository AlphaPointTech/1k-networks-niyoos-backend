<?php

/*
|--------------------------------------------------------------------------
| Main Application API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->namespace('V1')->group(function () {
    Route::get('/app-info', 'AppInfoController@index');
    Route::post('/send-otp', 'AuthController@sendOtp');
    Route::post('/login', 'AuthController@login');
    Route::get('/banners', 'BannerController@index');
    Route::get('/banners/{id}', 'BannerController@detail');
    Route::get('/offers', 'OfferController@index');
    Route::get('/offers/{id}', 'OfferController@detail');
    Route::get('/stores', 'StoreController@index');
    Route::get('loyalty/how-it-works', 'LoyaltyPointController@howitworks');
    Route::get('referral/how-it-works', 'LoyaltyPointController@howitworks');
    Route::get('1kmall/how-it-works', 'AppInfoController@howitworks');

    // Todo: Condition so that only razorpay' server can hit this URL.
    Route::post('/razorpay/callback', 'PaymentController@razorpayCallback');

    Route::group(['middleware' => ['assign.guard:customer', 'auth.jwt']], function () {
        Route::put('/profile', 'CustomerController@createProfile');
        Route::post('/apps', 'CustomerAppController@store');
    });

    Route::group(['middleware' => ['assign.guard:customer', 'auth.jwt', 'consumer.app']], function () {
        Route::get('/app/components/{page}', 'AppComponentController@index');
        Route::get('/dashboard', 'DashboardController@index');
        Route::get('/products', 'ProductController@index');
        Route::get('/products/{id}', 'ProductController@show');
        Route::get('/categories', 'CategoryController@index');
        Route::get('/brands', 'BrandController@index');

        Route::get('/search/products', 'SearchController@products');
        Route::get('/search/brands', 'SearchController@brands');
        Route::get('/search/categories', 'SearchController@categories');

        Route::get('/settings', 'SettingController@index');
        Route::post('/settings', 'SettingController@save');

        Route::get('/profile', 'CustomerController@getProfile');
        Route::post('/profile', 'CustomerController@updateProfile');

        Route::get('/address', 'CustomerAddressController@index');
        Route::post('/address', 'CustomerAddressController@store');
        Route::post('/address/{id}', 'CustomerAddressController@update');
        Route::delete('/address/{id}', 'CustomerAddressController@delete');

        Route::get('/coupons', 'CouponController@index');
        Route::get('/profile/coupons', 'CustomerController@getCoupons');

        Route::get('/points', 'LoyaltyPointController@index');
        Route::get('/points/timeline', 'LoyaltyPointController@timeline');

        Route::get('/cart', 'CartController@get');
        Route::post('/cart/add', 'CartController@add');
        Route::post('/cart/update', 'CartController@update');
        Route::post('/cart/coupon', 'CartController@setCoupon');
        Route::post('/cart/shipping', 'CartController@setShipping');
        Route::post('/cart/checkout', 'OrderController@store');

        Route::get('/preorder', 'PreorderController@index');
        Route::get('/preorder/search', 'PreorderController@search');
        Route::get('/preorder/cart', 'PreorderController@cart');
        Route::post('/preorder/cart/add', 'PreorderController@add');
        Route::post('/preorder/cart/update', 'PreorderController@update');
        Route::post('/preorder/cart/checkout', 'PreorderController@store');

        Route::get('/pay', 'PaymentController@index');
        Route::post('/payment/verify', 'PaymentController@verifyPayment');

        //TODO: Use this and remove cart checkout
        Route::get('/orders', 'OrderController@index');
        Route::get('/orders/history', 'OrderController@history');
        Route::get('/orders/{id}', 'OrderController@detail');
        Route::get('/orders/{id}/cancel', 'OrderController@cancel');

        Route::get('/referrals', 'ReferralController@index');
        Route::get('/recommendations', 'RecommendationController@index');

        Route::get('/ratings', 'RatingController@index');
        Route::post('/ratings', 'RatingController@save');

        Route::post('/feedback', 'FeedbackController@save');
        Route::post('/credit', 'CreditController@save');
        Route::post('/upload-invoice', 'OrderController@uploadCustomerInvoice');
        Route::post('/token', 'CustomerController@storeToken');

        Route::post('/ticket/new', 'TicketController@new');
        Route::post('/store/lead', 'StoreLeadController@generateLead');

        Route::prefix('game')->group(function () {
            Route::get('/store-validation', 'GameController@storeValidation');
            Route::prefix('scan')->group(function () {
                Route::get('/levels', 'ScanGameController@levels');
                Route::post('/start/{id}', 'ScanGameController@start');
                Route::post('/end/{id}', 'ScanGameController@end');
            });
        });
    });
});

Route::fallback(function () {
    return response()->json(['message' => 'Not Found.'], 404);
})->name('404');
