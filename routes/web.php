<?php

Route::get('/media/cache/{path}', 'ImageCacheController@index', function ($path) {
    return $path;
})->where('path', '.*');

Route::get('/solr/ping', function () {
    $solr = new App\Helpers\Search\Solr();
    echo $solr->ping()->getResponse()->getStatusCode();
});


Route::group(['middleware' => 'guest:web'], function () {
    Route::get('/login', ['as' => 'login', 'uses' => 'AuthController@index']);
    Route::post('/login', ['as' => 'authenticate', 'uses' => 'AuthController@login']);
});

Route::group(['middleware' => 'auth:web'], function () {

    Route::get('/', ['as' => 'dashboard', 'uses' => 'DashboardController@index']);
    Route::get('/logout', ['as' => 'logout', 'uses' => 'AuthController@logout']);
    Route::get('/profile', ['as' => 'profile', 'uses' => 'UserController@profile']);
    Route::post('/profile', ['as' => 'update.profile', 'uses' => 'UserController@updateProfile']);

    Route::get('/users', ['as' => 'users.index', 'uses' => 'UserController@index']);
    Route::get('/users/create', ['as' => 'users.create', 'uses' => 'UserController@create']);
    Route::get('/users/{id}', ['as' => 'users.edit', 'uses' => 'UserController@edit']);
    Route::post('/users/store', ['as' => 'users.store', 'uses' => 'UserController@store']);
    Route::post('/users/update', ['as' => 'users.update', 'uses' => 'UserController@update']);

    Route::get('/agents', ['as' => 'agents.index', 'uses' => 'AgentController@index']);
    Route::get('/agents/create', ['as' => 'agents.create', 'uses' => 'AgentController@create']);
    Route::get('/agents/{id}', ['as' => 'agents.edit', 'uses' => 'AgentController@edit']);
    Route::post('/agents/store', ['as' => 'agents.store', 'uses' => 'AgentController@store']);
    Route::post('/agents/update', ['as' => 'agents.update', 'uses' => 'AgentController@update']);
    Route::post('/agents/delete', ['as' => 'agents.delete', 'uses' => 'AgentController@delete']);

    Route::post('/permissions/store', ['as' => 'permissions.store', 'uses' => 'PermissionController@store']);
    Route::post('/permissions/update', ['as' => 'permissions.update', 'uses' => 'PermissionController@update']);
    Route::post('/permissions/delete', ['as' => 'permissions.delete', 'uses' => 'PermissionController@delete']);

    Route::get('/roles', ['as' => 'roles.index', 'uses' => 'RoleController@index']);
    Route::get('/roles/create', ['as' => 'roles.create', 'uses' => 'RoleController@create']);
    Route::get('/roles/{id}', ['as' => 'roles.edit', 'uses' => 'RoleController@edit']);
    Route::post('/roles/store', ['as' => 'roles.store', 'uses' => 'RoleController@store']);
    Route::post('/roles/update', ['as' => 'roles.update', 'uses' => 'RoleController@update']);
    Route::post('/roles/delete', ['as' => 'roles.delete', 'uses' => 'RoleController@delete']);
    Route::get('/pos-users', ['as' => 'pos-users.index', 'uses' => 'PosUserController@index']);
    Route::get('/pos-users/create', ['as' => 'pos-users.create', 'uses' => 'PosUserController@create']);
    Route::get('/pos-users/{id}', ['as' => 'pos-users.edit', 'uses' => 'PosUserController@edit']);
    Route::post('/pos-users/store', ['as' => 'pos-users.store', 'uses' => 'PosUserController@store']);
    Route::post('/pos-users/update', ['as' => 'pos-users.update', 'uses' => 'PosUserController@update']);

    Route::get('/products', ['as' => 'products.index', 'uses' => 'ProductController@index']);
    Route::get('/products/create', ['as' => 'products.create', 'uses' => 'ProductController@create']);
    Route::get('/products/{id}', ['as' => 'products.edit', 'uses' => 'ProductController@edit']);
    Route::post('/products/store', ['as' => 'products.store', 'uses' => 'ProductController@store']);
    Route::post('/products/update', ['as' => 'products.update', 'uses' => 'ProductController@update']);

    Route::get('/tags', ['as' => 'tags.index', 'uses' => 'TagController@index']);
    Route::get('/tags/create', ['as' => 'tags.create', 'uses' => 'TagController@create']);
    Route::get('/product-groups', ['as' => 'product-groups.index', 'uses' => 'ProductGroupController@index']);
    Route::get('/product-groups/{id}', ['as' => 'product-groups.edit', 'uses' => 'ProductGroupController@edit']);

    // Route::get('/tags/{id}/delete', ['as' => 'tags.delete', 'uses' => 'TagController@delete']);
    Route::get('/tags/{id}', ['as' => 'tags.edit', 'uses' => 'TagController@edit']);
    Route::post('/tags/store', ['as' => 'tags.store', 'uses' => 'TagController@store']);
    Route::post('/tags/update', ['as' => 'tags.update', 'uses' => 'TagController@update']);

    Route::get('/chains', ['as' => 'chains.index', 'uses' => 'ChainController@index']);
    Route::post('/chains/update', ['as' => 'chains.update', 'uses' => 'ChainController@update']);
    Route::post('/chains/update', ['as' => 'chains.update', 'uses' => 'ChainController@update']);

    Route::get('/importers', ['as' => 'importers.index', 'uses' => 'ImporterController@index']);
    Route::get('/importers/add', ['as' => 'importers.add', 'uses' => 'ImporterController@add']);
    Route::post('/importers/store', ['as' => 'importers.store', 'uses' => 'ImporterController@store']);


    Route::get('/stores', ['as' => 'stores.index', 'uses' => 'StoreController@index']);
    Route::get('/stores/create', ['as' => 'stores.create', 'uses' => 'StoreController@create']);
    Route::get('/stores/payment-qr', ['as' => 'stores.paymentQRCode', 'uses' => 'StoreController@getPaymentQRCode']);
    Route::get('/stores/{id}', ['as' => 'stores.edit', 'uses' => 'StoreController@edit']);
    Route::post('/stores/store', ['as' => 'stores.store', 'uses' => 'StoreController@store']);
    Route::post('/stores/update', ['as' => 'stores.update', 'uses' => 'StoreController@update']);
    Route::post('/stores/attributes/update', 'StoreController@updateStoreAttributes')->name('stores-attributes.update');

    Route::get('/app-components', ['as' => 'app-components.index', 'uses' => 'AppComponentController@index']);
    Route::post('/app-components', ['as' => 'app-components.store', 'uses' => 'AppComponentController@store']);
    Route::post('/app-components/{id}', ['as' => 'app-components.update', 'uses' => 'AppComponentController@update']);
    Route::delete('/app-components/{id}', ['as' => 'app-components.delete', 'uses' => 'AppComponentController@destroy']);
    Route::put('/app-components/order', ['as' => 'app-components.orderUpdate', 'uses' => 'AppComponentController@OrderUpdate']);
    Route::get('/app-components/suggest', ['as' => 'app-components.suggestProducts', 'uses' => 'AppComponentController@SuggestProducts']);

    Route::post('/app-component-units', ['as' => 'app-component-units.store', 'uses' => 'AppComponentUnitController@store']);
    Route::post('/app-component-units/{id}', ['as' => 'app-component-units.update', 'uses' => 'AppComponentUnitController@update']);
    Route::delete('/app-component-units/{id}', ['as' => 'app-component-units.destroy', 'uses' => 'AppComponentUnitController@destroy']);
    Route::put('/app-component-units/order', ['as' => 'app-component-units.orderUpdate', 'uses' => 'AppComponentUnitController@OrderUpdate']);

    Route::post('/app-images', ['as' => 'app-images.store', 'uses' => 'AppImageController@store']);
    Route::post('/app-images/{id}', ['as' => 'app-images.update', 'uses' => 'AppImageController@update']);
    Route::delete('/app-images/{id}', ['as' => 'app-images.destroy', 'uses' => 'AppImageController@destroy']);

    Route::resources([
        // "/app-components" => 'AppComponentController',
        // '/app-component-units' => 'AppComponentUnitController',
        '/app-objects' => 'AppObjectController',
        // '/app-images' => 'AppImageController',
    ]);

    Route::get('/coupons', ['as' => 'coupons.index', 'uses' => 'CouponController@index']);
    Route::get('/coupons/create', ['as' => 'coupons.create', 'uses' => 'CouponController@create']);
    Route::get('/coupons/{id}', ['as' => 'coupons.edit', 'uses' => 'CouponController@edit']);
    Route::post('/coupons/{id}/toggle', ['as' => 'coupons.toggle', 'uses' => 'CouponController@toggleVisibility']);
    Route::post('/coupons/store', ['as' => 'coupons.store', 'uses' => 'CouponController@store']);
    Route::post('/coupons/update', ['as' => 'coupons.update', 'uses' => 'CouponController@update']);

    Route::get('/offers', ['as' => 'offers.index', 'uses' => 'OfferController@index']);
    Route::get('/offers/create', ['as' => 'offers.create', 'uses' => 'OfferController@create']);
    Route::get('/offers/{id}', ['as' => 'offers.edit', 'uses' => 'OfferController@edit']);
    Route::post('/offers/store', ['as' => 'offers.store', 'uses' => 'OfferController@store']);
    Route::post('/offers/update', ['as' => 'offers.update', 'uses' => 'OfferController@update']);

    Route::get('/search/brands', 'SearchController@brands')->name('search.brands');
    Route::get('/search/categories', 'SearchController@categories')->name('search.categories');
    Route::get('/search/stores', 'SearchController@stores')->name('search.stores');
    Route::get('/search/products', 'SearchController@products')->name('search.products');
    Route::get('/search/customers', 'SearchController@customers')->name('search.customers');
    Route::get('/search/groups', 'SearchController@groups')->name('search.groups');
    Route::get('/search/tags', 'SearchController@tags')->name('search.tags');

    Route::get('/search/taxes', 'SearchController@taxes')->name('search.taxes');
    Route::get('/search/fast-tags', 'SearchController@fastTags')->name('search.fastTags');
    Route::get('/search/rules', 'SearchController@rules')->name('search.rules');

    Route::get('/orders', 'OrderController@index')->name('orders.index');
    Route::get('/orders/{id}', 'OrderController@view')->name('orders.view');
    Route::get('/orders/{id}/cancel-order', 'OrderController@cancelOrder')->name('orders.cancel');
    Route::get('/orders/{id}/status-pending', 'OrderController@moveToPending')->name('orders.pending-status');

    Route::get('/info-tab-pos', 'InfoTabController@index')->name('info-tab-pos.index');
    Route::post('/info-tab-pos', 'InfoTabController@create')->name('info-tab-pos.create');
    Route::post('/info-tab-pos/{id}', 'InfoTabController@update')->name('info-tab-pos.update');
    Route::post('/info-tab-pos/{id}/delete', 'InfoTabController@delete')->name('info-tab-pos.delete');

    Route::get('/customers', 'CustomerController@index')->name('customers.index');
    Route::get('/customers/{id}/orders', 'CustomerController@orders')->name('customers.orders');
    Route::get('/customers/{id}/points', 'CustomerController@points')->name('customers.points');
    Route::get('/customers/{id}', 'CustomerController@profile')->name('customers.profile');
    Route::post('/customers/{id}/status', 'CustomerController@status')->name('customers.profile.status');
    Route::post('/customers/{id}', 'CustomerController@update')->name('customers.profile.update');

    Route::get('/change-store/{id}', 'SettingController@changeStore')->name('change-store');
    Route::get('/sync/products', ['as' => 'products.sync', 'uses' => 'ProductController@syncNiyotailData']);

    Route::get('/daily-store-sales-report', ['as' => 'store.sales-report', 'uses' => 'Reports\DailyStoreSaleReportController@index']);
    Route::get('/store-sales-report', ['as' => 'store.sales', 'uses' => 'Reports\StoreSaleReportController@index']);
    Route::get('/order-items-report', ['as' => 'order-items.sales-report', 'uses' => 'Reports\OrderItemsReportController@index']);

    Route::group(['prefix' => 'jsonP'], function () {
        Route::get('/products', ['as' => 'products.json', 'uses' => 'ProductController@json']);
        Route::get('/daily-store-sales-report', ['as' => 'store.sales-report.json', 'uses' => 'Reports\DailyStoreSaleReportController@json']);
        Route::get('/order-items-report', ['as' => 'order-items.sales-report.json', 'uses' => 'Reports\OrderItemsReportController@json']);
    });

    Route::group(['prefix' => 'export'], function () {
        Route::get('/products', ['as' => 'products.csv', 'uses' => 'ProductController@export']);
        Route::get('/daily-store-sales-report', ['as' => 'store.sales-report.csv', 'uses' => 'Reports\DailyStoreSaleReportController@export']);
        Route::get('/order-items-report', ['as' => 'order-items.sales-report.csv', 'uses' => 'Reports\OrderItemsReportController@export']);
    });

    // Rules
    Route::get('/rules', ['as' => 'rules.index', 'uses' => 'RuleController@index']);
    Route::get('/rules/create', ['as' => 'rules.create', 'uses' => 'RuleController@create']);
    Route::post('/rules/store', ['as' => 'rules.store', 'uses' => 'RuleController@store']);
    Route::get('/rules/{id}', ['as' => 'rules.detail', 'uses' => 'RuleController@detail']);
    Route::post('/rules/{id}/update', ['as' => 'rules.detail.update', 'uses' => 'RuleController@update']);

    Route::get('/feedback', ['as' => 'feedback.index', 'uses' => 'FeedbackController@index']);

    Route::get('/tickets', ['as' => 'ticket.index', 'uses' => 'TicketController@index']);
    Route::get('/tickets/{id}', ['as' => 'ticket.form', 'uses' => 'TicketController@form']);
    Route::post('/tickets/form', ['as' => 'ticket.store', 'uses' => 'TicketController@store']);
    Route::post('/tickets/form/{id}', ['as' => 'ticket.update', 'uses' => 'TicketController@edit']);

    Route::get('/barcode/{productId}/{qty}', ['as' => 'barcode.labels', 'uses' => 'BarcodeController@generateLabels']);

    Route::get('/vpa/stores', ['as' => 'vpa.stores.index', 'uses' => 'VirtualPaymentController@index']);
    Route::get('/vpa/stores/{id}', ['as' => 'vpa.stores.payments', 'uses' => 'VirtualPaymentController@storePayments']);

    Route::get('/app-notifications', ['as' => 'app-notifications.index', 'uses' => 'AppNotificationController@index']);
    Route::get('/app-notifications/create', ['as' => 'app-notifications.create', 'uses' => 'AppNotificationController@create']);
    Route::post('/app-notifications/store', ['as' => 'app-notifications.store', 'uses' => 'AppNotificationController@store']);
    Route::get('/app-notifications/{id}', ['as' => 'app-notifications.edit', 'uses' => 'AppNotificationController@edit']);
    Route::post('/app-notifications/{id}', ['as' => 'app-notifications.update', 'uses' => 'AppNotificationController@update']);
    Route::get('/app-notifications/{id}/modify-status', ['as' => 'app-notifications.modify-status', 'uses' => 'AppNotificationController@modifyStatus']);

    Route::group(['prefix' => 'attribute-groups'], function () {
        Route::get('/', 'AttributeGroupController@index')->name('attribute-groups.index');
        Route::post('/store', 'AttributeGroupController@store')->name('attribute-groups.store');
        Route::post('/update', 'AttributeGroupController@update')->name('attribute-groups.update');

        //Attributes
        Route::get('/{id}/attributes', 'AttributeController@index')->name('attributes.index');
        Route::post('/attributes/store', 'AttributeController@store')->name('attributes.store');
        Route::post('/attributes/update', 'AttributeController@update')->name('attributes.update');
    });
});
