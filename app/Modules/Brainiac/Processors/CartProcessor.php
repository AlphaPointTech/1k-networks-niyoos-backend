<?php

namespace App\Modules\Brainiac\Processors;

use App\Models\Rule;
use App\Models\Expression;
use App\Modules\Brainiac\Validator;
use Illuminate\Support\Facades\Log;
use App\Modules\Brainiac\ActionExecutor;
use App\Modules\Brainiac\Providers\CartProvider;

class CartProcessor extends Processor
{
    private $provider;

    public function __construct(CartProvider $provider)
    {
        $this->provider = $provider;
    }

    protected function getType()
    {
        return Rule::TYPE_ORDER;
    }

    protected function setQuery($baseRulesQuery)
    {
        $provider = $this->provider;
        $baseRulesQuery->isUnderTotalLimit()
            ->isUnderUserLimit($provider->get(Expression::NAME_CUSTOMER))
            ->isUnderStoreLimit($provider->get(Expression::NAME_STORE))
            ->isValidForCoupon($provider->get(Expression::NAME_COUPON), $provider->get(Expression::NAME_CUSTOMER));

        $deviceId = $provider->get(Expression::NAME_DEVICE);
        if (!empty($deviceId)) {
            $baseRulesQuery->isUnderDeviceLimit($deviceId);
        }
    }

    protected function setCondition($conditionQuery)
    {
        $provider = $this->provider;
        $conditionQuery->whereValid('store', $provider->get(Expression::NAME_STORE))
            ->whereValid('medium', $provider->get(Expression::NAME_MEDIUM))
            ->whereValid('brand', $provider->get(Expression::NAME_BRAND))
            ->whereValid('category', $provider->get(Expression::NAME_CATEGORY))
            ->whereValid('tag', $provider->get(Expression::NAME_TAG));
    }

    protected function apply($rules)
    {
        Log::debug('Cart Rules ' . $rules->count());
        $provider = $this->provider;
        foreach ($rules as $rule) {
            if (Validator::isValid($rule, $provider)) {
                Log::debug('Cart Rule- ' . ' id:' . $rule->id . ' title: ' . $rule->name);
                $actionExecutor = new ActionExecutor();
                $actionExecutor->onCart($rule, $provider);
                if ($rule->stop == 1) {
                    break;
                }
            }
        }
    }
}
