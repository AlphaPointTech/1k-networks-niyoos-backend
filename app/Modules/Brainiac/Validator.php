<?php

namespace App\Modules\Brainiac;

use App\Models\Rule;
use App\Models\Expression;
use Illuminate\Support\Collection;
use App\Modules\Brainiac\Providers\Provider;
use App\Modules\Brainiac\Providers\CartProvider;
use App\Modules\Brainiac\Providers\CartItemProvider;

class Validator
{
    public static function isValid(Rule $rule, Provider $provider)
    {
        $validator = new Validator();
        foreach ($rule->attributes->keys() as $attribute) {
            if (!$validator->isValidAttribute($attribute, $rule->attributes, $provider)) {
                return false;
            }
        }
        return true;
    }

    public function isValidAttribute(string $attribute, Collection $attributes, Provider $provider)
    {
        $value = $provider->$attribute($attributes);
        if ($provider->isNumber($attribute)) {
            $expressions = $attributes->get($attribute)->get(Expression::OPERATOR_EQUAL);
            $valid = $expressions->some(function ($expression) use ($value) {
                return $expression->value <= $value && (empty($expression->max_value) || $value <= $expression->max_value);
            });
            return $valid;
        }

        $valid = true;
        $values = is_array($value) ? $value : [$value];
        $operators = $attributes->get($attribute);
        if ($operators->has(Expression::OPERATOR_EQUAL)) {
            $valid = $operators->get(Expression::OPERATOR_EQUAL)->whereIn('value', $values)->isNotEmpty();
        }
        if ($operators->has(Expression::OPERATOR_UNEQUAL)) {
            $expressions = $operators->get(Expression::OPERATOR_UNEQUAL);
            if ($provider instanceof CartProvider) {
                $matched = $provider->getCartItems()->some(function ($item) use ($expressions, $attribute, $provider) {
                    $itemProvider = new CartItemProvider($provider->getCart(), $item, $provider->getExtras());
                    $value = $itemProvider->$attribute();
                    $values = is_array($value) ? $value : [$value];
                    return $expressions->whereIn('value', $values)->isEmpty();
                });
                $valid = $valid && $matched;
            } elseif ($provider instanceof CartItemProvider) {
                $valid = $valid && $expressions->whereIn('value', $values)->isEmpty();
            }
        }
        return $valid;
    }
}
