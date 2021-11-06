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
    Route::post('/send-otp', 'AuthController@sendOtp');
    Route::post('/login', 'AuthController@login');
   
    Route::group(['middleware' => ['assign.guard:api', 'auth.jwt', 'pos.store', 'pos.logs']], function () {
        Route::get('/dashboard/stats', 'DashboardController@stats');
        Route::get('/user/me', 'AuthController@profile');
        Route::get('/customers', 'CustomerController@index');
        Route::get('/customers/{id}/points', 'CustomerController@getPoints');
        Route::get('/customers/{id}', 'CustomerController@getSingleCustomer');
        Route::get('/products', 'ProductController@index');
        Route::get('/orders', 'OrderController@index');
        Route::post('/orders', 'OrderController@create');
        Route::get('/customers/{id}/points', 'CustomerController@getPoints');
        Route::post('/customers/{id}/points/lock', 'CustomerController@lockPoints');
        Route::post('/customers/{id}/points/unlock', 'CustomerController@unlockPoints');
        Route::get('/rules', 'RuleController@index');
        Route::get('/store', 'StoreController@index');
    });
    Route::get('/info-tab', 'InfoTabController@index');

    Route::post('/callback/ezetap', 'PaymentCallbackController@ezetap');
});
