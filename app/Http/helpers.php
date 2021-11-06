<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Arr;
if (!function_exists('getDomain')) {
    /**
     * Return App Domain.
     *
     * @return string
     */
    function getDomain()
    {
        return substr(strstr(request()->root(), '.', 0), 1);
    }
}

if (!function_exists('getPassword')) {
    /**
     * @param string $salt
     *
     * @return int
     */
    function getPassword($salt='')
    {
        return str_random(2).$salt.str_random(3);
    }
}

if (! function_exists('mysqlDateTime')) {
    function mysqlDateTime($dateTime)
    {
        return date('Y-m-d H:i:s', strtotime($dateTime));
    }
}

if (!function_exists('generateOtp')) {
    function generateOtp()
    {
        if (App::environment('local')) {
            return 123456;
        }
        return rand(100000, 999999);
    }
}

if (!function_exists('getBaseUnits')) {
    function getBaseUnits()
    {
        $baseUnits = Arr::where(config('units'), function($val, $unit){
            return $unit == $val['base_unit'];
        });

        return array_keys($baseUnits);
    }
}

if (!function_exists('getBaseUnitsByCode')) {
    function getBaseUnitsByCode($code)
    {
        $baseUnit = Arr::where(config('units'), function($val, $unit) use($code){
            return $code == $val['short_code'];
        });
        return key($baseUnit);
    }
}

if (!function_exists('inclusiveTaxAmount')) {
    function inclusiveTaxAmount($amount, $rate)
    {
        $amountWithoutTax = $amount / (1 + ($rate / 100));
        return $amount - $amountWithoutTax;
    }
}
