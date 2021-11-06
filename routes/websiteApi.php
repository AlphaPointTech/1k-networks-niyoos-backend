<?php

Route::prefix('v1')->namespace('V1')->group(function () {
    Route::get('/app/components/{page}', 'AppComponentController@index');
    Route::post('/email-contact', 'EmailController@sendContactEmail');
    Route::post('/email-partner-request', 'EmailController@sendPartnerRequestEmail');
    Route::post('/public-stores', 'PublicStoreController@index');
});
