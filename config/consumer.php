<?php

    return [
              "APP_VERSION" => env('LATEST_APP_VERSION', 1),
              "FORCE_VERSION" => env('FORCE_UPDATE_APP_VERSION',false),
              "SUPPORTED_LANGUAGES" => ["en","hi"],
              "AGE_GROUPS" => [
                  ['id'=>1, "group"=>"0 - 15"],
                  ['id'=>2, "group"=>"16 - 20"],
                  ['id'=>3, "group"=>"21 - 25"],
                  ['id'=>4, "group"=>"26 - 35"],
                  ['id'=>5, "group"=>"36 - 45"],
                  ['id'=>6, "group"=>"46 +"],
              ],
              "CHAIN_ID" => 1,
              "AppComponentsCountInHome" => 10,
    ];
?>
