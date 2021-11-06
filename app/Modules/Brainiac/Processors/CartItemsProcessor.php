<?php

namespace App\Modules\Brainiac\Processors;

use App\Models\Rule;
use App\Models\Expression;
use App\Modules\Brainiac\Validator;
use Illuminate\Support\Facades\Log;
use App\Modules\Brainiac\ActionExecutor;
use App\Modules\Brainiac\Providers\CartProvider;
use App\Modules\Brainiac\Providers\CartItemProvider;

class CartItemsProcessor extends Processor
{
    private $provider;

    public function __construct(CartProvider $provider)
    {
        $this->provider = $provider;
    }

    protected function getType()
    {
        return Rule::TYPE_PRODUCT;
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
        $cartItems = $provider->getCartItems();
        $conditionQuery->whereValid('store', $provider->get(Expression::NAME_STORE))
            ->whereValid('medium', $provider->get(Expression::NAME_MEDIUM));
        $conditionQuery->where(function ($groupQuery) use ($provider, $cartItems) {
            foreach ($cartItems as $cartItem) {
                $groupQuery->orWhere(function ($itemQuery) use ($provider, $cartItem) {
                    $itemProvider = new CartItemProvider($provider->getCart(), $cartItem, $provider->getExtras());
                    $itemQuery->whereValid('product', $itemProvider->get(Expression::NAME_PRODUCT))
                        ->whereValid('price', $itemProvider->get(Expression::NAME_PRICE), true)
                        ->whereValid('tag', $itemProvider->get(Expression::NAME_TAG))
                        ->whereValid('brand', $itemProvider->get(Expression::NAME_BRAND))
                        ->whereValid('category', $itemProvider->get(Expression::NAME_CATEGORY))
                        ->whereValid('quantity', $itemProvider->get(Expression::NAME_QUANTITY), true);
                });
            }
        });
    }

    protected function apply($rules)
    {
        Log::debug('Item Rules' . $rules->count());
        $provider = $this->provider;
        foreach ($provider->getCartItems() as $cartItem) {
            $itemProvider = new CartItemProvider($provider->getCart(), $cartItem, $provider->getExtras());
            foreach ($rules as $rule) {
                if (Validator::isValid($rule, $itemProvider)) {
                    Log::debug('Item Rule' . $rule->name);
                    $actionExecutor = new ActionExecutor();
                    $actionExecutor->onItem($rule, $itemProvider);
                    if ($rule->stop == 1) {
                        break;
                    }
                }
            }
        }
    }
}
