<?php

namespace App\Modules\Brainiac\Providers;

use App\Models\Expression;

abstract class Provider
{
    public function get($name)
    {
        return $this->$name();
    }

    public function isNumber($name)
    {
        $numbers = [
            Expression::NAME_MRP,
            Expression::NAME_PRICE,
            Expression::NAME_QUANTITY,
            Expression::NAME_TOTAL_AMOUNT,
            Expression::NAME_TOTAL_QUANTITY,
            Expression::NAME_CART_AMOUNT,
            Expression::NAME_CART_QUANTITY
        ];
        return in_array($name, $numbers);
    }
}
