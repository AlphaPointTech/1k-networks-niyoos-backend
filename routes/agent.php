<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| AGENT API Routes
|--------------------------------------------------------------------------
|
*/

Route::prefix('v1')->namespace('V1')->group(function () {
    Route::post('/send-otp', 'AuthController@sendOtp');
    Route::post('/login', 'AuthController@login');

    Route::group(['middleware' => ['assign.guard:agent','auth.jwt']], function () {
        Route::get('/products', 'ProductController@index');
        Route::get('/stores', 'SearchController@allStores');

        Route::get('/search/products', 'SearchController@products');
        Route::get('/search/stores', 'SearchController@stores');
        Route::get('/search/brands', 'SearchController@brands');
        Route::get('/search/categories', 'SearchController@categories');
        Route::get('/search/taxes', 'SearchController@taxes');
        Route::get('/search/racks', 'SearchController@racks');

        Route::post('/product/request', 'ProductController@requestProduct');
        Route::post('/stock/request', 'ProductController@updateStock');
        Route::get('/timeline', 'ProductController@timeline');

        Route::post('/audit/start', 'StockAuditController@start');
    });
});
