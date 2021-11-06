<?php
return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Sms Service
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party Sms services such
    | as Twilio, Sns, Gupshup and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */
    'default' => 'gupshup',

    'sns' => [
        'key' => env('AWS_KEY'),
        'secret' => env('AWS_SECRET'),
        'region' => env('SNS_REGION'),
        'version' => env('SNS_VERSION', 'latest')
    ],

    'gupshup' => [
        'url' => env('GUPSHUP_URL', 'http://enterprise.smsgupshup.com/GatewayAPI/rest'),
        'user' => env('GUPSHUP_USER'),
        'password' => env('GUPSHUP_PASSWORD')
    ],

    'gupshup_txn' => [
        'url' => env('GUPSHUP_URL', 'http://enterprise.smsgupshup.com/GatewayAPI/rest'),
        'user' => env('GUPSHUP_TXN_USER'),
        'password' => env('GUPSHUP_TXN_PASSWORD')
    ],

    'otp_key' => [
      'local' => 'u1tmDlYOtSD',
      'production' => 'P3dggfecVDJ'
    ],

    'app_download_link' => "https://1kirana.app.link/QBHOeHmJnab"
];
