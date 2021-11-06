<?php
/*
|--------------------------------------------------------------------------
| TICKETING API Routes
|--------------------------------------------------------------------------
|
*/

Route::prefix('v1')->namespace('V1')->group(function () {

    Route::post('/login', 'AuthController@login');

    Route::group(['middleware' => ['assign.guard:users', 'auth.jwt']], function () {
        Route::post('/logout', 'AuthController@logout');
        Route::get('/list', 'TicketController@index');
        Route::post('/create', 'TicketController@create');
        Route::post('/update/status', 'TicketController@updateStatus');
        Route::post('/assign-customer', 'TicketController@assignCustomer');
        Route::post('/assign-store', 'TicketController@assignStore');
        Route::post('/add-remark', 'TicketController@addRemark');
        Route::post('/add-attachments', 'TicketController@addAttachments');
        Route::post('/change-priority', 'TicketController@changePriority');
        Route::post('/assign-ticket', 'TicketController@assignTicket');

        Route::get('/config', 'TicketController@getConfigurations');

        Route::prefix('search')->group(function () {
            Route::get('/customers', 'SearchController@customers');
            Route::get('/users', 'SearchController@users');
            Route::get('/stores', 'SearchController@stores');
            Route::get('/tickets', 'SearchController@tickets');
        });
    });
});
