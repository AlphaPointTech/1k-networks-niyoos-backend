<?php
return [

    /*
    |--------------------------------------------------------------------------
    | Default Payment Driver
    |--------------------------------------------------------------------------
    |
    */

    'default' => env('DEFAULT_PAYMENT_DRIVER', 'razorpay'),

    /*
    |--------------------------------------------------------------------------
    | Payment Drivers
    |--------------------------------------------------------------------------
    |
    */

    'paytm' => [
        'mid' => env('PAYTM_MID'),
        'merchant_key' => env('PAYTM_MERCHANT_KEY',''),
        'gratification_merchant_key' => env('PAYTM_GRATIFICATION_MERCHANT_KEY',''),
        'merchant_guid' => env('PAYTM_MERCHANT_GUID',''),
        'url' => env('PAYTM_URL', 'https://pguat.paytm.com/'),
        'industry_type' => env('PAYTM_INDUSTRY_TYPE_ID'),
        'website_web' => env('PAYTM_WEBSITE_WEB'),
        'website_wap' => env('PAYTM_WEBSITE_WAP'),
        'callback_url' => env('PAYTM_CALLBACK_URL'),
        'refund_url' => env('PAYTM_REFUND_URL','https://securegw.paytm.in/refund/HANDLER_INTERNAL/REFUND'),
        'refund_status_url' => env('PAYTM_STATUS_REFUND_URL','https://securegw.paytm.in/refund/HANDLER_INTERNAL/getRefundStatus'),
    ],

    'razorpay'=>[
        'key' => env('RAZORPAY_API_KEY'),
        'secret' => env('RAZORPAY_API_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET')
    ],

    'amazonpay'=>[
        'mid' => env('AMAZONPAY_MID'),
        'secret_key'=>env('AMAZONPAY_SECRET_KEY'),
        'access_key' => env('AMAZONPAY_ACCESS_KEY'),
        'base_url' => env('AMAZONPAY_BASE_URL'),
        'return_url' => env('AMAZONPAY_RETURN_URL')
    ],
];
