<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Acl Switch
    |--------------------------------------------------------------------------
    |
    | Here you may specify that you want to use ACL or not.
    |
    */

    'acl'=>env('ACL', false),

    /*
    |--------------------------------------------------------------------------
    | Acl Super Role
    |--------------------------------------------------------------------------
    |
    | Here you may specify the super role for bypassing ACL.
    |
    */

    'acl_super_role' =>'admin',

    'nt_tax_group_mapping' => [
      //NT Tax  => App Tax
      1 => 4,
      2 => 3,
      3 => 2,
      4 => 1,
      5 => 6,
      6 => 5,
      8 => 1,
      9 => 1,
      10 => 1,
      12 => 1,
    ],

    'points' => [
      'earn' => [
        'spent_per_point' => 100,
        'referrer_points' => 200,
        'referee_points' => 200,
      ]
    ],

    'top_stores' => 50,
    'auto_replenish_stores' => [8, 10, 22],

    'customer_support_number' => '011-42213344'
];
